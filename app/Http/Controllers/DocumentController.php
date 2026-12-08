<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = Document::with('uploader')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file'  => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $file = $request->file('file');
        $data = [
            'title'       => $request->input('title'),
            'file_name'   => $file->getClientOriginalName(),
            'mime_type'   => $file->getMimeType(),
            'file_size'   => $file->getSize(),
            'notes'       => $request->input('notes'),
            'uploaded_by' => $request->user()->id,
        ];

        // Uploader sur Cloudinary si configuré, sinon fallback local
        if ($this->cloudinaryConfigured()) {
            try {
                $cloudinary = app(CloudinaryService::class);
                $result     = $cloudinary->upload($file, 'amena-energy/documents');

                $data['file_path']            = $result['public_id'];
                $data['cloudinary_public_id'] = $result['public_id'];
                $data['cloudinary_url']       = $result['url'];
            } catch (\Throwable $e) {
                // Fallback sur stockage local si Cloudinary échoue
                $data['file_path'] = $this->storeLocally($file);
            }
        } else {
            $data['file_path'] = $this->storeLocally($file);
        }

        Document::create($data);

        return redirect()->route('documents.index')
            ->with('success', 'Document téléversé avec succès.');
    }

    public function download(Document $document)
    {
        // Si le document est sur Cloudinary, rediriger vers l'URL CDN
        if ($document->storedOnCloudinary()) {
            return redirect($document->cloudinary_url);
        }

        // Fallback : stockage local
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Fichier introuvable.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->file_name
        );
    }

    public function destroy(Document $document)
    {
        // Supprimer de Cloudinary si applicable
        if ($document->storedOnCloudinary()) {
            try {
                $cloudinary = app(CloudinaryService::class);
                $cloudinary->delete($document->cloudinary_public_id, $document->isImage());
            } catch (\Throwable) {
                // On supprime quand même l'entrée DB même si Cloudinary échoue
            }
        } else {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document supprimé.');
    }

    private function storeLocally(\Illuminate\Http\UploadedFile $file): string
    {
        $ext  = $file->getClientOriginalExtension();
        $name = \Illuminate\Support\Str::uuid() . '.' . $ext;
        return $file->storeAs('documents/' . date('Y/m'), $name, 'local');
    }

    private function cloudinaryConfigured(): bool
    {
        return !empty(config('cloudinary.cloud_name'))
            && config('cloudinary.cloud_name') !== 'your_cloud_name';
    }
}

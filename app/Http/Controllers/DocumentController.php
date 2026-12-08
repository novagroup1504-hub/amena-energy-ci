<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function index()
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

        $file   = $request->file('file');
        $result = $this->cloudinary->upload($file, 'amena-energy/documents');

        Document::create([
            'title'               => $request->input('title'),
            'file_name'           => $file->getClientOriginalName(),
            'mime_type'           => $file->getMimeType(),
            'file_size'           => $file->getSize(),
            'file_path'           => $result['public_id'],
            'cloudinary_public_id'=> $result['public_id'],
            'cloudinary_url'      => $result['url'],
            'notes'               => $request->input('notes'),
            'uploaded_by'         => $request->user()->id,
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Document téléversé avec succès.');
    }

    /**
     * Télécharger = redirection directe vers l'URL Cloudinary (CDN).
     * Pas de passage par le serveur Laravel.
     */
    public function download(Document $document)
    {
        if (!$document->cloudinary_url) {
            abort(404, 'Fichier non disponible.');
        }

        return redirect($document->cloudinary_url);
    }

    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $document->update($validated);

        return redirect()->route('documents.index')
            ->with('success', 'Document mis à jour.');
    }

    public function destroy(Document $document)
    {
        if ($document->cloudinary_public_id) {
            $this->cloudinary->delete($document->cloudinary_public_id, $document->isImage());
        }

        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document supprimé.');
    }
}

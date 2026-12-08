<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    private Cloudinary $client;

    public function __construct()
    {
        // Utilise CLOUDINARY_URL : cloudinary://api_key:api_secret@cloud_name
        $url = config('cloudinary.cloud_url')
            ?: env('CLOUDINARY_URL');

        $this->client = new Cloudinary($url);
    }

    /**
     * Upload un fichier vers Cloudinary.
     */
    public function upload(UploadedFile $file, string $folder = 'amena-energy'): array
    {
        $isImage      = str_starts_with($file->getMimeType(), 'image/');
        $resourceType = $isImage ? 'image' : 'raw';

        $result = $this->client->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder'          => $folder,
                'resource_type'   => $resourceType,
                'unique_filename' => true,
                'overwrite'       => false,
            ]
        );

        return [
            'public_id' => $result['public_id'],
            'url'       => $result['secure_url'],
            'mime'      => $file->getMimeType(),
            'bytes'     => (int) $result['bytes'],
        ];
    }

    /**
     * Supprimer un fichier par son public_id.
     */
    public function delete(string $publicId, bool $isImage = true): void
    {
        $resourceType = $isImage ? 'image' : 'raw';
        $this->client->uploadApi()->destroy($publicId, ['resource_type' => $resourceType]);
    }
}

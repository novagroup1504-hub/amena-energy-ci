<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'file_path', 'file_name', 'mime_type', 'file_size',
        'cloudinary_public_id', 'cloudinary_url',
        'documentable_type', 'documentable_id', 'notes', 'uploaded_by',
    ];

    protected $casts = ['file_size' => 'integer'];

    public function documentable()
    {
        return $this->morphTo();
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function humanSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024)    return $bytes . ' o';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / 1048576, 1) . ' Mo';
    }

    /**
     * URL d'affichage/téléchargement : Cloudinary si disponible, sinon route locale.
     */
    public function displayUrl(): string
    {
        return $this->cloudinary_url ?: route('documents.download', $this->id);
    }

    public function storedOnCloudinary(): bool
    {
        return !empty($this->cloudinary_public_id);
    }
}

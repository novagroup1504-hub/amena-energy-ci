<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Cloudinary public_id pour suppression + transformations futures
            $table->string('cloudinary_public_id', 500)->nullable()->after('file_path');
            // URL directe Cloudinary (CDN)
            $table->string('cloudinary_url', 1000)->nullable()->after('cloudinary_public_id');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['cloudinary_public_id', 'cloudinary_url']);
        });
    }
};

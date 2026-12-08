<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citernes', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('immatriculation', 50)->nullable()->unique();
            $table->unsignedInteger('capacite_litres')->nullable();
            $table->enum('statut', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citernes');
    }
};

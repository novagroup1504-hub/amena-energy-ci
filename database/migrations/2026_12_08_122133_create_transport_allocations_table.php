<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_id')->constrained()->cascadeOnDelete();
            $table->foreignId('station_id')->constrained();
            $table->integer('volume');           // m³
            $table->bigInteger('rate_snapshot'); // FCFA/m³ au moment de la saisie
            $table->bigInteger('amount');        // = volume × rate_snapshot (FCFA)
            $table->timestamps();

            $table->index(['transport_id', 'station_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_allocations');
    }
};

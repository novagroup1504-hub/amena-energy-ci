<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->foreignId('citerne_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('citernes')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Citerne::class);
            $table->dropColumn('citerne_id');
        });
    }
};

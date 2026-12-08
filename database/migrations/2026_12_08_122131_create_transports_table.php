<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transports', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('reference', 50)->unique()->nullable();
            $table->text('notes')->nullable();
            $table->bigInteger('total_amount')->default(0); // FCFA, calculé automatiquement
            $table->string('status', 20)->default('draft'); // draft, validated, cancelled
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('validated_by')->nullable()->constrained('users');
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transports');
    }
};

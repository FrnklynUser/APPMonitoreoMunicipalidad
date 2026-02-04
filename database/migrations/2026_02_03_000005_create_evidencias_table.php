<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incidencia_id')->constrained('incidencias')->onDelete('cascade');
            $table->enum('tipo', ['foto', 'video', 'audio', 'nota'])->default('foto');
            $table->string('ruta', 500)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
            
            $table->index('incidencia_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidencias');
    }
};

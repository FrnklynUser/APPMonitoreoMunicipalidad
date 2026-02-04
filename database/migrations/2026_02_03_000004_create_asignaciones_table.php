<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incidencia_id')->constrained('incidencias')->onDelete('cascade');
            $table->foreignId('unidad_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('operador_id')->constrained('users')->onDelete('restrict');
            $table->text('mensaje')->nullable();
            $table->boolean('apoyo_policial')->default(false);
            $table->boolean('apoyo_bomberos')->default(false);
            $table->timestamp('fecha_asignacion')->useCurrent();
            $table->timestamps();
            
            $table->index('incidencia_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};

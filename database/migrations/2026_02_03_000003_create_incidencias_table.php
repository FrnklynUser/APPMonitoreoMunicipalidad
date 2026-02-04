<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tipo_incidencia_id')->constrained('tipos_incidencias')->onDelete('restrict');
            $table->enum('estado', ['pendiente', 'asignado', 'en_proceso', 'atendido', 'no_procede'])->default('pendiente');
            $table->text('descripcion')->nullable();
            $table->decimal('latitud', 10, 8);
            $table->decimal('longitud', 11, 8);
            $table->enum('precision_gps', ['alta', 'media', 'baja'])->default('media');
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('fecha_asignacion')->nullable();
            $table->timestamp('fecha_llegada')->nullable();
            $table->timestamp('fecha_cierre')->nullable();
            $table->timestamps();
            
            $table->index(['estado', 'fecha_registro']);
            $table->index(['latitud', 'longitud']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};

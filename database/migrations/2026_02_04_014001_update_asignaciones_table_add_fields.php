<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asignaciones', function (Blueprint $table) {
            // Add new fields from Table 6
            $table->renameColumn('operador_id', 'usuario_registro_id');
            $table->timestamp('hora_asignacion')->nullable()->after('fecha_asignacion');
            $table->json('ubicacion_gps')->nullable()->after('hora_asignacion');
            $table->string('estado_actual', 50)->nullable()->after('ubicacion_gps');
            $table->json('linea_tiempo')->nullable()->after('estado_actual');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asignaciones', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['hora_asignacion', 'ubicacion_gps', 'estado_actual', 'linea_tiempo']);
            
            // Rename column back
            $table->renameColumn('usuario_registro_id', 'operador_id');
        });
    }
};

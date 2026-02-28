<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new fields from Table 5
        Schema::table('incidencias', function (Blueprint $table) {
            // Add codigo_incidencia column if it doesn't exist
            if (!Schema::hasColumn('incidencias', 'codigo_incidencia')) {
                $table->string('codigo_incidencia', 50)->unique()->after('id');
            }
            
            // Add new fields from Table 5
            $table->string('tipo_usuario', 50)->after('codigo_incidencia')->nullable();
            $table->string('codigo_usuario', 50)->after('tipo_usuario')->nullable();
            
            // Update precision_gps enum to match documentation
            $table->enum('precision_gps', ['alta', 'media', 'baja'])->default('media')->change();
            
            // Make sure estado enum includes all required values
            $table->enum('estado', ['pendiente', 'en_evaluacion', 'asignado', 'en_proceso', 'atendido', 'no_procede', 'cerrado'])->default('pendiente')->change();
        });
        
        // Copy data from codigo to codigo_incidencia if needed
        DB::statement('UPDATE incidencias SET codigo_incidencia = codigo WHERE codigo_incidencia IS NULL OR codigo_incidencia = "" OR codigo_incidencia = \'\'');
        
        // Remove the codigo column if it still exists
        Schema::table('incidencias', function (Blueprint $table) {
            if (Schema::hasColumn('incidencias', 'codigo')) {
                $table->dropColumn('codigo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            // Add back the codigo column
            $table->string('codigo', 50)->unique()->after('id');
            
            // Remove the new columns
            $table->dropColumn(['codigo_incidencia', 'tipo_usuario', 'codigo_usuario']);
            
            // Revert the enums
            $table->enum('precision_gps', ['alta', 'media', 'baja'])->default('media')->change();
            $table->enum('estado', ['pendiente', 'en_evaluacion', 'asignado', 'en_proceso', 'atendido', 'no_procede'])->default('pendiente')->change();
        });
    }
};
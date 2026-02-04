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
        Schema::table('evidencias', function (Blueprint $table) {
            // Add new fields
            $table->renameColumn('ruta', 'ruta_archivo');
            $table->renameColumn('notas', 'descripcion');
            $table->timestamp('fecha_registro')->nullable()->after('descripcion');
            
            // Update the tipo enum to include all required types
            $table->enum('tipo', ['foto', 'video', 'audio', 'nota'])->default('foto')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evidencias', function (Blueprint $table) {
            // Revert column renames
            $table->renameColumn('ruta_archivo', 'ruta');
            $table->renameColumn('descripcion', 'notas');
            
            // Remove the new column
            $table->dropColumn('fecha_registro');
            
            // Revert enum
            $table->enum('tipo', ['foto', 'video', 'audio', 'nota'])->default('foto')->change();
        });
    }
};

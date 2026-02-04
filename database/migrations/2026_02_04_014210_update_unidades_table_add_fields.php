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
        Schema::table('unidades', function (Blueprint $table) {
            // Add new fields
            $table->string('estado_actual', 50)->nullable()->after('tipo');
            $table->json('ubicacion_actual')->nullable()->after('estado_actual');
            
            // Update the tipo enum to match documentation
            $table->enum('tipo', ['patrulla', 'moto', 'sereno_a_pie', 'camara', 'unidad_rapida', 'patrulla_1', 'patrulla_2', 'moto_1'])->default('patrulla')->change();
        });
        
        // Now rename the column
        Schema::table('unidades', function (Blueprint $table) {
            $table->renameColumn('tipo', 'tipo_unidad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('unidades', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['estado_actual', 'ubicacion_actual']);
            
            // Rename column back
            $table->renameColumn('tipo_unidad', 'tipo');
            
            // Revert enum
            $table->enum('tipo', ['patrulla', 'moto', 'sereno_a_pie', 'camara', 'unidad_rapida'])->default('patrulla')->change();
        });
    }
};

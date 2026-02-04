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
        // Check if we need to rename the column
        if (Schema::hasColumn('unidades', 'tipo') && !Schema::hasColumn('unidades', 'tipo_unidad')) {
            // First, create the new column with the extended enum
            Schema::table('unidades', function (Blueprint $table) {
                $table->enum('tipo_unidad', ['patrulla', 'moto', 'sereno_a_pie', 'camara', 'unidad_rapida', 'patrulla_1', 'patrulla_2', 'moto_1'])->default('patrulla')->after('nombre');
            });
            
            // Copy data from old column to new column
            DB::statement('UPDATE unidades SET tipo_unidad = tipo');
            
            // Drop the old column
            Schema::table('unidades', function (Blueprint $table) {
                $table->dropColumn('tipo');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if we need to revert the column rename
        if (Schema::hasColumn('unidades', 'tipo_unidad') && !Schema::hasColumn('unidades', 'tipo')) {
            // Create the old column
            Schema::table('unidades', function (Blueprint $table) {
                $table->enum('tipo', ['patrulla', 'moto', 'sereno_a_pie', 'camara', 'unidad_rapida'])->default('patrulla')->after('nombre');
            });
            
            // Copy data back
            DB::statement('UPDATE unidades SET tipo = tipo_unidad');
            
            // Drop the new column
            Schema::table('unidades', function (Blueprint $table) {
                $table->dropColumn('tipo_unidad');
            });
        }
    }
};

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
            // Add user_id to track who uploaded the evidence
            $table->foreignId('usuario_id')->nullable()->constrained('users')->after('incidencia_id');
            
            // Add unidad_id to track which unit uploaded the evidence
            $table->foreignId('unidad_id')->nullable()->constrained('unidades')->after('usuario_id');
            
            // Add index for better query performance
            $table->index(['usuario_id', 'unidad_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evidencias', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
            $table->dropForeign(['unidad_id']);
            $table->dropColumn(['usuario_id', 'unidad_id']);
        });
    }
};

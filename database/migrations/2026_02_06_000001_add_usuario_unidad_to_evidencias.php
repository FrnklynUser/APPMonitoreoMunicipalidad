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
            // Add user_id to track who uploaded the evidence (without foreign key constraint initially)
            $table->unsignedBigInteger('usuario_id')->nullable()->after('incidencia_id');
            
            // Add unidad_id to track which unit uploaded the evidence (without foreign key constraint initially)
            $table->unsignedBigInteger('unidad_id')->nullable()->after('usuario_id');
            
            // Add index for better query performance
            $table->index(['usuario_id', 'unidad_id']);
        });

        // Add foreign key constraints separately to avoid issues with existing data
        Schema::table('evidencias', function (Blueprint $table) {
            // Only add foreign key if the referenced tables exist and have data
            if (Schema::hasTable('users')) {
                $table->foreign('usuario_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('set null')
                      ->onUpdate('cascade');
            }
            
            if (Schema::hasTable('unidades')) {
                $table->foreign('unidad_id')
                      ->references('id')
                      ->on('unidades')
                      ->onDelete('set null')
                      ->onUpdate('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evidencias', function (Blueprint $table) {
            // Drop foreign key constraints first
            if (Schema::hasColumn('evidencias', 'usuario_id')) {
                $table->dropForeign(['usuario_id']);
            }
            if (Schema::hasColumn('evidencias', 'unidad_id')) {
                $table->dropForeign(['unidad_id']);
            }
            
            // Then drop columns
            $table->dropColumn(['usuario_id', 'unidad_id']);
        });
    }
};

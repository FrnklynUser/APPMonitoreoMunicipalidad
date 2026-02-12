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
            
            // Note: Enum change will be handled separately due to DB engine limitations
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
            
            // Note: Enum revert will be handled separately
        });
    }
};

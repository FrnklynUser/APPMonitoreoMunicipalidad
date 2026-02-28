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
        Schema::table('incidencias', function (Blueprint $table) {
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media')->after('estado');
            $table->string('zona')->nullable()->after('prioridad');
            
            // To update enum in MySQL/MariaDB we can use DB::statement or change() if doctrine/dbal is installed
            // For simplicity and since it's a new state, we'll use DB::statement to be safe with enums
            DB::statement("ALTER TABLE incidencias MODIFY COLUMN estado ENUM('pendiente', 'en_evaluacion', 'asignado', 'en_proceso', 'atendido', 'no_procede') NOT NULL DEFAULT 'pendiente'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropColumn(['prioridad', 'zona']);
            DB::statement("ALTER TABLE incidencias MODIFY COLUMN estado ENUM('pendiente', 'en_evaluacion', 'asignado', 'en_proceso', 'atendido', 'no_procede') NOT NULL DEFAULT 'pendiente'");
        });
    }
};

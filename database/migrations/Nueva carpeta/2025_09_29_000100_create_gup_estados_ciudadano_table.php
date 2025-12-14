<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('gen_estados_ciudadanos')) {
            Schema::create('gen_estados_ciudadanos', function (Blueprint $table) {
                $table->id();
                $table->string('name', 60);
                $table->timestamps();
            });

            // Seed básico (1=Activo, 2=Inactivo)
            DB::table('gen_estados_ciudadanos')->insert([
                ['id' => 1, 'name' => 'Activo', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 2, 'name' => 'Inactivo', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Agregar columna a gup_ciudadanos si no existe
        if (!Schema::hasColumn('gup_ciudadanos', 'id_estado_ciudadano')) {
            Schema::table('gup_ciudadanos', function (Blueprint $table) {
                $table->unsignedBigInteger('id_estado_ciudadano')->default(1)->after('id_pension');
                $table->foreign('id_estado_ciudadano')->references('id')->on('gen_estados_ciudadanos');
            });

            // Backfill: mapear booleano estado (si existe) a catálogo (1 activo, 2 inactivo)
            if (Schema::hasColumn('gup_ciudadanos', 'estado')) {
                DB::statement("UPDATE gup_ciudadanos SET id_estado_ciudadano = CASE WHEN estado = 0 THEN 2 ELSE 1 END");
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gup_ciudadanos')) {
            if (Schema::hasColumn('gup_ciudadanos', 'id_estado_ciudadano')) {
                Schema::table('gup_ciudadanos', function (Blueprint $table) {
                    $table->dropForeign(['id_estado_ciudadano']);
                    $table->dropColumn('id_estado_ciudadano');
                });
            }
        }
        Schema::dropIfExists('gen_estados_ciudadanos');
    }
};

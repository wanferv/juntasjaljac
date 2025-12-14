<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Crear tabla de tipos de entidades ofertantes
        if (!Schema::hasTable('gup_o_tipos_entidades_ofertantes')) {
            Schema::create('gup_o_tipos_entidades_ofertantes', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 50)->unique();
            });

            // Insertar datos iniciales
            DB::table('gup_o_tipos_entidades_ofertantes')->insert([
                ['id' => 1, 'tipo' => 'Entidad territorial'],
                ['id' => 2, 'tipo' => 'Entidad nacional'],
                ['id' => 3, 'tipo' => 'Universidad pública'],
                ['id' => 4, 'tipo' => 'ONG']
            ]);
        }

        // Crear tabla de entidades ofertantes
        if (!Schema::hasTable('gup_o_entidades_ofertantes')) {
            Schema::create('gup_o_entidades_ofertantes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150)->unique();
                $table->unsignedBigInteger('id_tipo_entidad')->default(1);
                $table->string('contacto', 100)->nullable();
                $table->string('telefono', 30)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('direccion', 150)->nullable();
                $table->timestamps();

                $table->foreign('id_tipo_entidad')
                    ->references('id')
                    ->on('gup_o_tipos_entidades_ofertantes')
                    ->onDelete('restrict');

                $table->index('id_tipo_entidad');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_o_entidades_ofertantes');
        Schema::dropIfExists('gup_o_tipos_entidades_ofertantes');
    }
};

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
        Schema::create('gj_ju_juntas', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->unsignedBigInteger('id_tipo_junta');
            $table->string('direccion', 255);
            $table->unsignedInteger('id_ciudad');
            $table->unsignedInteger('id_comuna')->nullable();
            $table->unsignedInteger('id_barrio')->nullable();
            $table->unsignedInteger('id_vereda')->nullable();
            $table->unsignedInteger('id_corregimiento')->nullable();
            $table->unsignedInteger('id_zona')->nullable();
            $table->unsignedBigInteger('id_localidad')->nullable();
            $table->unsignedBigInteger('id_estado_junta');
            $table->string('lat', 100)->nullable();
            $table->string('log', 100)->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_tipo_junta')
                  ->references('id')
                  ->on('gj_ju_tipos_juntas')
                  ->onUpdate('cascade');

            $table->foreign('id_localidad')
                  ->references('id')
                  ->on('gj_ju_localidades')
                  ->onUpdate('cascade');

            $table->foreign('id_estado_junta')
                  ->references('id')
                  ->on('gj_ju_estado_juntas')
                  ->onUpdate('cascade');

            // Índices
            $table->index('id_tipo_junta');
            $table->index('id_ciudad');
            $table->index('id_comuna');
            $table->index('id_barrio');
            $table->index('id_vereda');
            $table->index('id_corregimiento');
            $table->index('id_zona');
            $table->index('id_localidad');
            $table->index('id_estado_junta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gj_ju_juntas');
    }
};

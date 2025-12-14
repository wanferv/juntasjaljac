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
        if (!Schema::hasTable('gup_ciudadanos')) {
            Schema::create('gup_ciudadanos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tipo_identificacion_id')->nullable();
                $table->string('identificacion', 20)->unique();
                $table->string('nombre1', 50);
                $table->string('nombre2', 50)->nullable();
                $table->string('apellido1', 50);
                $table->string('apellido2', 50)->nullable();
                $table->date('fecha_nacimiento');
                $table->unsignedBigInteger('genero_id')->nullable();
                $table->unsignedBigInteger('pais_id')->nullable();
                $table->unsignedBigInteger('departamento_id')->nullable();
                $table->unsignedBigInteger('ciudad_id')->nullable();
                $table->unsignedBigInteger('barrio_id')->nullable();
                $table->text('direccion')->nullable();
                $table->string('telefono', 15)->nullable();
                $table->string('email', 100)->nullable();
                $table->unsignedBigInteger('estado_civil_id')->nullable();
                $table->unsignedBigInteger('grupo_etnico_id')->nullable();
                $table->unsignedBigInteger('discapacidad_id')->nullable();
                $table->unsignedBigInteger('nivel_educativo_id')->nullable();
                $table->unsignedBigInteger('ocupacion_id')->nullable();
                $table->tinyInteger('estrato')->nullable();
                $table->decimal('latitud', 10, 8)->nullable();
                $table->decimal('longitud', 11, 8)->nullable();
                $table->text('observaciones')->nullable();
                $table->boolean('estado')->default(true);
                $table->timestamps();

                // Índices
                $table->index('identificacion');
                $table->index('tipo_identificacion_id');
                $table->index('genero_id');
                $table->index('pais_id');
                $table->index('departamento_id');
                $table->index('ciudad_id');
                $table->index('barrio_id');
                $table->index('estado_civil_id');
                $table->index('grupo_etnico_id');
                $table->index('discapacidad_id');
                $table->index('nivel_educativo_id');
                $table->index('ocupacion_id');
                $table->index('estado');
                $table->index(['apellido1', 'apellido2', 'nombre1', 'nombre2']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_ciudadanos');
    }
};
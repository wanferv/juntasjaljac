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
        // Tabla de categorías de solicitudes
        Schema::create('gup_sc_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('descripcion', 500)->nullable();
            $table->string('color', 20)->default('#3b82f6');
            $table->string('icono', 50)->default('ti-file-text');
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
        });

        // Tabla de estados de solicitudes
        Schema::create('gup_sc_estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('descripcion', 200)->nullable();
            $table->string('color', 20)->default('#6c757d');
            $table->boolean('es_final')->default(false);
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tabla principal de solicitudes
        Schema::create('gup_sc_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_solicitud', 20)->unique();
            $table->unsignedBigInteger('ciudadano_id');
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('estado_id');
            $table->string('asunto', 200);
            $table->text('descripcion');
            $table->string('ubicacion', 300)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->json('adjuntos')->nullable();
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media');
            $table->unsignedBigInteger('asignado_a')->nullable();
            $table->timestamp('fecha_asignacion')->nullable();
            $table->timestamp('fecha_cierre')->nullable();
            $table->text('observaciones_cierre')->nullable();
            $table->integer('calificacion')->nullable();
            $table->text('comentario_calificacion')->nullable();
            $table->timestamp('fecha_calificacion')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('ciudadano_id')->references('id')->on('gup_ciudadanos')->onDelete('restrict');
            $table->foreign('categoria_id')->references('id')->on('gup_sc_categorias')->onDelete('restrict');
            $table->foreign('estado_id')->references('id')->on('gup_sc_estados')->onDelete('restrict');
            $table->foreign('asignado_a')->references('id')->on('users')->onDelete('set null');

            $table->index('numero_solicitud');
            $table->index('ciudadano_id');
            $table->index('estado_id');
            $table->index('created_at');
        });

        // Tabla de seguimiento de solicitudes
        Schema::create('gup_sc_seguimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitud_id');
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('estado_anterior_id')->nullable();
            $table->unsignedBigInteger('estado_nuevo_id');
            $table->text('comentario')->nullable();
            $table->json('adjuntos')->nullable();
            $table->boolean('visible_solicitante')->default(true);
            $table->timestamps();

            $table->foreign('solicitud_id')->references('id')->on('gup_sc_solicitudes')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('estado_anterior_id')->references('id')->on('gup_sc_estados')->onDelete('set null');
            $table->foreign('estado_nuevo_id')->references('id')->on('gup_sc_estados')->onDelete('restrict');

            $table->index('solicitud_id');
            $table->index('created_at');
        });

        // Tabla de notificaciones de solicitudes
        Schema::create('gup_sc_notificaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitud_id');
            $table->unsignedBigInteger('ciudadano_id');
            $table->string('tipo', 50);
            $table->string('titulo', 200);
            $table->text('mensaje');
            $table->boolean('leida')->default(false);
            $table->timestamp('fecha_lectura')->nullable();
            $table->timestamps();

            $table->foreign('solicitud_id')->references('id')->on('gup_sc_solicitudes')->onDelete('cascade');
            $table->foreign('ciudadano_id')->references('id')->on('gup_ciudadanos')->onDelete('cascade');

            $table->index('ciudadano_id');
            $table->index('leida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_sc_notificaciones');
        Schema::dropIfExists('gup_sc_seguimientos');
        Schema::dropIfExists('gup_sc_solicitudes');
        Schema::dropIfExists('gup_sc_estados');
        Schema::dropIfExists('gup_sc_categorias');
    }
};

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
        // Tabla de estados de asignación
        Schema::create('gup_o_estados_asignacion', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('descripcion', 255)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tabla principal de asignaciones
        Schema::create('gup_o_asignaciones', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_oferta'); // bigint sin unsigned
            $table->bigInteger('id_postulacion')->nullable(); // bigint sin unsigned
            $table->unsignedBigInteger('id_ciudadano')->nullable(); // bigint unsigned
            $table->integer('id_comunidad')->nullable(); // int sin unsigned
            $table->foreignId('id_estado_asignacion')->constrained('gup_o_estados_asignacion')->onDelete('restrict');
            
            // Definir las claves foráneas después
            $table->foreign('id_oferta')->references('id')->on('gup_o_ofertas')->onDelete('cascade');
            $table->foreign('id_postulacion')->references('id')->on('gup_o_postulacion_ofertas')->onDelete('set null');
            $table->foreign('id_ciudadano')->references('id')->on('gup_ciudadanos')->onDelete('cascade');
            $table->foreign('id_comunidad')->references('id')->on('gup_c_comunidades')->onDelete('cascade');
            
            $table->date('fecha_asignacion');
            $table->date('fecha_inicio_entrega')->nullable();
            $table->date('fecha_fin_entrega')->nullable();
            
            $table->decimal('monto_asignado', 15, 2)->nullable();
            $table->integer('cantidad_beneficio')->nullable();
            $table->string('unidad_medida', 50)->nullable(); // ej: "unidades", "personas", "familias"
            
            $table->text('observaciones')->nullable();
            $table->text('condiciones')->nullable();
            $table->json('documentos')->nullable(); // Rutas de documentos adjuntos
            
            $table->foreignId('asignado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimizar consultas con nombres cortos
            $table->index(['id_oferta', 'fecha_asignacion'], 'idx_asig_oferta_fecha');
            $table->index(['id_estado_asignacion'], 'idx_asig_estado');
            $table->index(['fecha_asignacion'], 'idx_asig_fecha');
        });

        // Tabla de seguimientos de asignaciones
        Schema::create('gup_o_seguimientos_asignacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_asignacion')->constrained('gup_o_asignaciones')->onDelete('cascade');
            
            $table->date('fecha_seguimiento');
            $table->string('tipo_seguimiento', 100); // ej: "Llamada", "Visita", "Correo", "Entrega"
            $table->text('descripcion');
            $table->text('observaciones')->nullable();
            
            $table->decimal('porcentaje_avance', 5, 2)->nullable(); // 0.00 - 100.00
            $table->string('estado_encontrado', 100)->nullable();
            
            $table->json('archivos_adjuntos')->nullable();
            $table->string('ubicacion_gps', 100)->nullable(); // lat,lng
            
            $table->foreignId('id_usuario')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
            
            // Índices con nombres personalizados más cortos
            $table->index(['id_asignacion', 'fecha_seguimiento'], 'idx_seg_asig_fecha');
        });

        // Insertar estados por defecto
        DB::table('gup_o_estados_asignacion')->insert([
            ['name' => 'Pendiente', 'descripcion' => 'Asignación pendiente de aprobación', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Aprobada', 'descripcion' => 'Asignación aprobada y lista para entrega', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'En Proceso', 'descripcion' => 'Entrega en proceso', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Entregada', 'descripcion' => 'Ayuda entregada completamente', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Parcialmente Entregada', 'descripcion' => 'Entrega parcial realizada', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cancelada', 'descripcion' => 'Asignación cancelada', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rechazada', 'descripcion' => 'Asignación rechazada', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_o_seguimientos_asignacion');
        Schema::dropIfExists('gup_o_asignaciones');
        Schema::dropIfExists('gup_o_estados_asignacion');
    }
};

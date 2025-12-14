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
        // Tabla de tipos de contratos
        if (!Schema::hasTable('gj_doc_tipos_contrato')) {
            Schema::create('gj_doc_tipos_contrato', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('descripcion', 255)->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();
            });

            DB::table('gj_doc_tipos_contrato')->insert([
                ['id' => 1, 'name' => 'Aprobación Automática', 'descripcion' => 'Aprueba documentos cuando se cumplen condiciones específicas', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 2, 'name' => 'Validación Multi-Firma', 'descripcion' => 'Requiere múltiples firmas para validar el documento', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 3, 'name' => 'Vencimiento Automático', 'descripcion' => 'Marca documentos como vencidos después de un período', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 4, 'name' => 'Notificación en Cadena', 'descripcion' => 'Envía notificaciones automáticas según eventos', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Tabla de contratos inteligentes
        if (!Schema::hasTable('gj_doc_contratos')) {
            Schema::create('gj_doc_contratos', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->text('descripcion')->nullable();
                $table->foreignId('id_tipo_contrato')->constrained('gj_doc_tipos_contrato')->onUpdate('cascade');
                $table->json('condiciones'); // Reglas en formato JSON
                $table->json('acciones'); // Acciones a ejecutar cuando se cumplan condiciones
                $table->boolean('activo')->default(true);
                $table->integer('prioridad')->default(1); // Orden de ejecución
                $table->unsignedBigInteger('id_user_creador');
                $table->timestamps();

                $table->foreign('id_user_creador')->references('id')->on('users')->onUpdate('cascade');
            });
        }

        // Tabla de ejecuciones de contratos (historial)
        if (!Schema::hasTable('gj_doc_contratos_ejecuciones')) {
            Schema::create('gj_doc_contratos_ejecuciones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_contrato')->constrained('gj_doc_contratos')->onDelete('cascade');
                $table->integer('id_documento')->nullable();
                $table->string('evento_disparador', 100); // created, updated, approved, etc.
                $table->json('condiciones_evaluadas'); // Resultado de evaluación de condiciones
                $table->boolean('condiciones_cumplidas');
                $table->json('acciones_ejecutadas')->nullable(); // Log de acciones realizadas
                $table->text('resultado')->nullable();
                $table->timestamp('ejecutado_at');
                $table->timestamps();

                $table->foreign('id_documento')->references('id')->on('gj_doc_documentos')->onDelete('set null');
            });
        }

        // Tabla de firmas digitales (para contrato multi-firma)
        if (!Schema::hasTable('gj_doc_firmas_digitales')) {
            Schema::create('gj_doc_firmas_digitales', function (Blueprint $table) {
                $table->id();
                $table->integer('id_documento');
                $table->unsignedBigInteger('id_usuario_firmante');
                $table->string('hash_firma', 255); // Hash de la firma digital
                $table->text('comentario')->nullable();
                $table->timestamp('firmado_at');
                $table->timestamps();

                $table->foreign('id_documento')->references('id')->on('gj_doc_documentos')->onDelete('cascade');
                $table->foreign('id_usuario_firmante')->references('id')->on('users')->onUpdate('cascade');
                
                // Un usuario solo puede firmar una vez por documento
                $table->unique(['id_documento', 'id_usuario_firmante']);
            });
        }

        // Agregar nuevo estado de documento: "Pendiente Aprobación"
        DB::table('gj_doc_estados_documentos')->insertOrIgnore([
            ['id' => 3, 'name' => 'Pendiente Aprobación'],
            ['id' => 4, 'name' => 'Aprobado'],
            ['id' => 5, 'name' => 'Rechazado'],
            ['id' => 6, 'name' => 'Vencido'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gj_doc_firmas_digitales');
        Schema::dropIfExists('gj_doc_contratos_ejecuciones');
        Schema::dropIfExists('gj_doc_contratos');
        Schema::dropIfExists('gj_doc_tipos_contrato');
        
        // Revertir estados de documento
        DB::table('gj_doc_estados_documentos')->whereIn('id', [3, 4, 5, 6])->delete();
    }
};

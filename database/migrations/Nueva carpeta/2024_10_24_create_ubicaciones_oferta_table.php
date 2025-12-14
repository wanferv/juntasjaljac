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
        Schema::create('gup_o_ubicaciones_oferta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_id')
                  ->constrained('gup_o_ofertas')
                  ->onDelete('cascade')
                  ->comment('ID de la oferta asociada');
            
            // Tipo de ubicación
            $table->enum('tipo_ubicacion', ['punto', 'area'])
                  ->default('punto')
                  ->comment('Tipo: punto único o área geográfica');
            
            // Para puntos (compatibilidad)
            $table->decimal('latitud', 10, 8)->nullable()->comment('Latitud del punto');
            $table->decimal('longitud', 11, 8)->nullable()->comment('Longitud del punto');
            
            // Para áreas
            $table->enum('tipo_area', ['circulo', 'poligono', 'rectangulo'])
                  ->nullable()
                  ->comment('Tipo de área: círculo, polígono o rectángulo');
            
            // Metadatos del área
            $table->integer('radio_metros')
                  ->nullable()
                  ->comment('Radio en metros (solo para círculos)');
            
            $table->decimal('area_m2', 15, 2)
                  ->nullable()
                  ->comment('Área calculada en metros cuadrados');
            
            $table->integer('num_vertices')
                  ->nullable()
                  ->comment('Número de vértices (para polígonos)');
            
            // Centro del área (para filtrado rápido)
            $table->decimal('centro_lat', 10, 8)
                  ->nullable()
                  ->comment('Latitud del centro del área');
            
            $table->decimal('centro_lng', 11, 8)
                  ->nullable()
                  ->comment('Longitud del centro del área');
            
            // Información descriptiva
            $table->string('nombre')->nullable()->comment('Nombre descriptivo del área');
            $table->text('descripcion')->nullable()->comment('Descripción del área');
            
            // Auditoría
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('tipo_ubicacion');
            $table->index('tipo_area');
            $table->index(['centro_lat', 'centro_lng']);
        });
        
        // Agregar columna GEOMETRY usando SQL raw (Blueprint no soporta GEOMETRY nativamente)
        DB::statement('ALTER TABLE gup_o_ubicaciones_oferta ADD COLUMN geometry GEOMETRY NOT NULL AFTER descripcion');
        DB::statement('CREATE SPATIAL INDEX idx_geometry ON gup_o_ubicaciones_oferta(geometry)');
        
        // Agregar columna GeoJSON como respaldo
        DB::statement('ALTER TABLE gup_o_ubicaciones_oferta ADD COLUMN geojson JSON NULL AFTER geometry');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_o_ubicaciones_oferta');
    }
};

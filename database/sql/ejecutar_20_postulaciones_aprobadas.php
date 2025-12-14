<?php

/**
 * Script para insertar 20 postulaciones APROBADAS
 * Basado en datos reales de ciudadanos y ofertas
 */

require __DIR__ . '/../../vendor/autoload.php';

$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==========================================================\n";
echo "  INSERCIÓN DE 20 POSTULACIONES APROBADAS\n";
echo "==========================================================\n\n";

DB::beginTransaction();

try {
    // Obtener ofertas activas
    $ofertas = DB::table('gup_o_ofertas')
        ->select('id', 'nombre_servicio')
        ->where('id_estado', 3)
        ->get()
        ->keyBy('id');
    
    echo "✓ Ofertas activas encontradas: " . $ofertas->count() . "\n";
    
    // Obtener ciudadanos
    $ciudadanos = DB::table('gup_ciudadanos')
        ->select('id', DB::raw('`1er_nombre` as nombre1'), DB::raw('`1er_apellido` as apellido1'), 'numero_identificacion')
        ->get()
        ->keyBy('id');
    
    echo "✓ Ciudadanos encontrados: " . $ciudadanos->count() . "\n\n";
    
    // Array con las 20 postulaciones aprobadas
    $postulaciones = [
        // POSTULACIÓN 1: ALEXANDER GAMBOA a Alfabetización Digital
        [
            'id_oferta' => 3,
            'id_ciudadano' => 1,
            'fecha_postulacion' => '2025-01-10 08:30:00',
            'observaciones' => 'Postulación aprobada - Cumple todos los requisitos'
        ],
        
        // POSTULACIÓN 2: VIRGINIA VALVERDE a Formación en Gastronomía
        [
            'id_oferta' => 5,
            'id_ciudadano' => 2,
            'fecha_postulacion' => '2025-01-12 10:15:00',
            'observaciones' => 'Aprobada - Excelente perfil para el programa'
        ],
        
        // POSTULACIÓN 3: RUTH PATIÑO a Subsidio de Mejoramiento de Vivienda
        [
            'id_oferta' => 7,
            'id_ciudadano' => 3,
            'fecha_postulacion' => '2025-01-15 09:45:00',
            'observaciones' => 'Aprobada - Vivienda cumple criterios de vulnerabilidad'
        ],
        
        // POSTULACIÓN 4: pepito gomez a Programa de Reasentamiento
        [
            'id_oferta' => 8,
            'id_ciudadano' => 4,
            'fecha_postulacion' => '2025-01-18 11:20:00',
            'observaciones' => 'Aprobada - Familia en zona de riesgo por deslizamiento'
        ],
        
        // POSTULACIÓN 5: juliana2 alvarez a Escuelas Deportivas
        [
            'id_oferta' => 9,
            'id_ciudadano' => 5,
            'fecha_postulacion' => '2025-01-20 14:00:00',
            'observaciones' => 'Aprobada - Hijos menores cumple rango de edad'
        ],
        
        // POSTULACIÓN 6: laura sanchez a Comedores Comunitarios
        [
            'id_oferta' => 11,
            'id_ciudadano' => 6,
            'fecha_postulacion' => '2025-01-22 08:15:00',
            'observaciones' => 'Aprobada - Familia clasificada en vulnerabilidad alta'
        ],
        
        // POSTULACIÓN 7: JORGE SOTO a Huertas Urbanas
        [
            'id_oferta' => 12,
            'id_ciudadano' => 7,
            'fecha_postulacion' => '2025-01-25 10:30:00',
            'observaciones' => 'Aprobada - Espacio adecuado para huerta familiar'
        ],
        
        // POSTULACIÓN 8: MARTHA RODRIGUEZ a Atención Víctimas del Conflicto
        [
            'id_oferta' => 13,
            'id_ciudadano' => 8,
            'fecha_postulacion' => '2025-01-28 09:00:00',
            'observaciones' => 'Aprobada - Registro en RUV validado exitosamente'
        ],
        
        // POSTULACIÓN 9: SIMON MORALES a Programa de Inclusión Discapacidad
        [
            'id_oferta' => 14,
            'id_ciudadano' => 107,
            'fecha_postulacion' => '2025-02-01 11:45:00',
            'observaciones' => 'Aprobada - Certificado de discapacidad vigente'
        ],
        
        // POSTULACIÓN 10: VALERIA ROJAS a Guardianes Ambientales
        [
            'id_oferta' => 15,
            'id_ciudadano' => 108,
            'fecha_postulacion' => '2025-02-03 13:20:00',
            'observaciones' => 'Aprobada - Perfil de liderazgo comunitario confirmado'
        ],
        
        // POSTULACIÓN 11: ALEXANDER GAMBOA a Talleres de Arte y Cultura
        [
            'id_oferta' => 16,
            'id_ciudadano' => 1,
            'fecha_postulacion' => '2025-02-05 15:00:00',
            'observaciones' => 'Aprobada - Interés en desarrollo artístico comunitario'
        ],
        
        // POSTULACIÓN 12: VIRGINIA VALVERDE a prueba editaata
        [
            'id_oferta' => 17,
            'id_ciudadano' => 2,
            'fecha_postulacion' => '2025-02-08 08:45:00',
            'observaciones' => 'Aprobada - Documentación completa y verificada'
        ],
        
        // POSTULACIÓN 13: RUTH PATIÑO a Programa de futbol joven
        [
            'id_oferta' => 20,
            'id_ciudadano' => 3,
            'fecha_postulacion' => '2025-02-10 10:15:00',
            'observaciones' => 'Aprobada - Hijos en rango de edad para programa deportivo'
        ],
        
        // POSTULACIÓN 14: pepito gomez a Comedores Comunitarios
        [
            'id_oferta' => 11,
            'id_ciudadano' => 4,
            'fecha_postulacion' => '2025-02-12 12:30:00',
            'observaciones' => 'Aprobada - Sisben categoría A validado'
        ],
        
        // POSTULACIÓN 15: juliana2 alvarez a Subsidio de Mejoramiento de Vivienda
        [
            'id_oferta' => 7,
            'id_ciudadano' => 5,
            'fecha_postulacion' => '2025-02-15 14:00:00',
            'observaciones' => 'Aprobada - Vivienda requiere mejoras prioritarias'
        ],
        
        // POSTULACIÓN 16: laura sanchez a Escuelas Deportivas
        [
            'id_oferta' => 9,
            'id_ciudadano' => 6,
            'fecha_postulacion' => '2025-02-18 09:30:00',
            'observaciones' => 'Aprobada - Menores inscritos exitosamente'
        ],
        
        // POSTULACIÓN 17: JORGE SOTO a Atención Víctimas del Conflicto
        [
            'id_oferta' => 13,
            'id_ciudadano' => 7,
            'fecha_postulacion' => '2025-02-20 11:00:00',
            'observaciones' => 'Aprobada - Proceso de reparación en curso'
        ],
        
        // POSTULACIÓN 18: MARTHA RODRIGUEZ a Guardianes Ambientales
        [
            'id_oferta' => 15,
            'id_ciudadano' => 8,
            'fecha_postulacion' => '2025-02-22 13:45:00',
            'observaciones' => 'Aprobada - Compromiso ambiental demostrado'
        ],
        
        // POSTULACIÓN 19: SIMON MORALES a Huertas Urbanas
        [
            'id_oferta' => 12,
            'id_ciudadano' => 107,
            'fecha_postulacion' => '2025-02-25 15:20:00',
            'observaciones' => 'Aprobada - Terraza disponible para cultivo urbano'
        ],
        
        // POSTULACIÓN 20: VALERIA ROJAS a Formación en Gastronomía
        [
            'id_oferta' => 5,
            'id_ciudadano' => 108,
            'fecha_postulacion' => '2025-02-28 08:00:00',
            'observaciones' => 'Aprobada - Interés en formación técnica certificada'
        ],
    ];
    
    $insertadas = 0;
    $errores = 0;
    $duplicadas = 0;
    
    echo "==========================================================\n";
    echo "  INSERTANDO POSTULACIONES\n";
    echo "==========================================================\n\n";
    
    foreach ($postulaciones as $index => $postulacion) {
        $numero = $index + 1;
        
        // Validar que exista el ciudadano
        if (!isset($ciudadanos[$postulacion['id_ciudadano']])) {
            echo "⚠ Postulación #{$numero}: Ciudadano ID {$postulacion['id_ciudadano']} no existe\n";
            $errores++;
            continue;
        }
        
        // Validar que exista la oferta
        if (!isset($ofertas[$postulacion['id_oferta']])) {
            echo "⚠ Postulación #{$numero}: Oferta ID {$postulacion['id_oferta']} no existe o no está activa\n";
            $errores++;
            continue;
        }
        
        // Verificar si ya existe la postulación (ciudadano + oferta)
        $existente = DB::table('gup_o_postulacion_ofertas')
            ->where('id_oferta', $postulacion['id_oferta'])
            ->where('id_ciudadano', $postulacion['id_ciudadano'])
            ->first();
        
        if ($existente) {
            $ciudadano = $ciudadanos[$postulacion['id_ciudadano']];
            $oferta = $ofertas[$postulacion['id_oferta']];
            echo "⊘ Postulación #{$numero} ya existe (ID: {$existente->id})\n";
            echo "  → Ciudadano: {$ciudadano->nombre1} {$ciudadano->apellido1}\n";
            echo "  → Oferta: {$oferta->nombre_servicio}\n\n";
            $duplicadas++;
            continue;
        }
        
        $ciudadano = $ciudadanos[$postulacion['id_ciudadano']];
        $oferta = $ofertas[$postulacion['id_oferta']];
        
        // Insertar postulación
        $postulacionId = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $postulacion['id_oferta'],
            'id_tipo_postulante' => 1, // Ciudadano individual
            'id_ciudadano' => $postulacion['id_ciudadano'],
            'id_comunidad' => null,
            'fecha_postulacion' => $postulacion['fecha_postulacion'],
            'id_estado' => 3, // Estado: Aceptado
            'observaciones' => $postulacion['observaciones'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        echo "✓ Postulación #{$numero} creada (ID: {$postulacionId})\n";
        echo "  → Ciudadano: {$ciudadano->nombre1} {$ciudadano->apellido1} ({$ciudadano->numero_identificacion})\n";
        echo "  → Oferta: {$oferta->nombre_servicio}\n";
        echo "  → Estado: APROBADA\n";
        echo "  → Fecha: {$postulacion['fecha_postulacion']}\n\n";
        
        $insertadas++;
    }
    
    DB::commit();
    
    echo "==========================================================\n";
    echo "  RESUMEN DE EJECUCIÓN\n";
    echo "==========================================================\n\n";
    echo "Postulaciones creadas: {$insertadas}\n";
    echo "Postulaciones duplicadas (omitidas): {$duplicadas}\n";
    echo "Errores: {$errores}\n\n";
    
    // Mostrar resumen de postulaciones aprobadas
    echo "==========================================================\n";
    echo "  POSTULACIONES APROBADAS EN BASE DE DATOS\n";
    echo "==========================================================\n\n";
    
    $resumen = DB::table('gup_o_postulacion_ofertas as po')
        ->join('gup_ciudadanos as c', 'po.id_ciudadano', '=', 'c.id')
        ->join('gup_o_ofertas as o', 'po.id_oferta', '=', 'o.id')
        ->select(
            'po.id',
            DB::raw('CONCAT(c.`1er_nombre`, " ", c.`1er_apellido`) as ciudadano'),
            'c.numero_identificacion',
            'o.nombre_servicio',
            'po.fecha_postulacion',
            'po.observaciones'
        )
        ->where('po.id_estado', 3)
        ->orderBy('po.id', 'desc')
        ->limit(20)
        ->get();
    
    foreach ($resumen as $item) {
        echo "ID {$item->id}: {$item->ciudadano} ({$item->numero_identificacion})\n";
        echo "   → {$item->nombre_servicio}\n";
        echo "   → Fecha: {$item->fecha_postulacion}\n";
        echo "   → {$item->observaciones}\n\n";
    }
    
    echo "==========================================================\n";
    echo "✓ PROCESO COMPLETADO EXITOSAMENTE\n";
    echo "==========================================================\n";
    
} catch (Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
    echo "Archivo: " . $e->getFile() . "\n\n";
    echo "Transacción revertida.\n";
    exit(1);
}

<?php
/**
 * Script para ejecutar inserciones de postulaciones de ejemplo
 * Usa los IDs reales de la base de datos
 */

require __DIR__ . '/../../vendor/autoload.php';

$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n========================================\n";
echo "EJECUTANDO SCRIPT DE POSTULACIONES\n";
echo "========================================\n\n";

try {
    // Obtener IDs reales
    echo "1. Obteniendo IDs reales de la base de datos...\n\n";
    
    $ofertas = DB::table('gup_o_ofertas')
        ->select('id', 'nombre_servicio')
        ->where('id_estado', 3)
        ->limit(10)
        ->get();
    
    $ciudadanos = DB::table('gup_ciudadanos')
        ->select('id', DB::raw('`1er_nombre` as nombre1'), DB::raw('`1er_apellido` as apellido1'))
        ->limit(10)
        ->get();
    
    $requerimientos = DB::table('gup_o_oferta_requerimientos')
        ->select('id', 'id_oferta')
        ->limit(20)
        ->get()
        ->groupBy('id_oferta');
    
    echo "   ✓ Ofertas activas encontradas: " . $ofertas->count() . "\n";
    echo "   ✓ Ciudadanos encontrados: " . $ciudadanos->count() . "\n";
    echo "   ✓ Requerimientos encontrados: " . $requerimientos->flatten()->count() . "\n\n";
    
    if ($ofertas->isEmpty() || $ciudadanos->isEmpty()) {
        echo "ERROR: No hay suficientes datos para crear postulaciones.\n";
        echo "Asegúrate de tener ofertas activas y ciudadanos en la BD.\n";
        exit(1);
    }
    
    echo "2. Iniciando transacción...\n\n";
    DB::beginTransaction();
    
    $postulacionesCreadas = 0;
    $requerimientosCreados = 0;
    
    // POSTULACIÓN 1: En Revisión
    if (isset($ofertas[0]) && isset($ciudadanos[0])) {
        $oferta1 = $ofertas[0];
        $ciudadano1 = $ciudadanos[0];
        
        echo "   Creando postulación 1: {$ciudadano1->nombre1} {$ciudadano1->apellido1} → {$oferta1->nombre_servicio}\n";
        
        $postulacionId1 = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $oferta1->id,
            'id_tipo_postulante' => 1,
            'id_ciudadano' => $ciudadano1->id,
            'id_comunidad' => null,
            'fecha_postulacion' => '2025-01-15 10:30:00',
            'id_estado' => 1,
            'observaciones' => 'Postulación de ejemplo - En Revisión',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $postulacionesCreadas++;
        
        // Agregar requerimientos si existen para esta oferta
        if (isset($requerimientos[$oferta1->id])) {
            $reqsOferta = $requerimientos[$oferta1->id]->take(3);
            foreach ($reqsOferta as $req) {
                DB::table('gup_o_postulacion_requerimientos')->insert([
                    'id_postulacion' => $postulacionId1,
                    'id_requerimiento' => $req->id,
                    'cumple' => null,
                    'archivo_adjunto' => 'postulaciones/documentos/ejemplo_doc_' . $req->id . '.pdf',
                    'observaciones' => 'Documento en revisión',
                    'verificado_por' => null,
                    'fecha_verificacion' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $requerimientosCreados++;
            }
        }
    }
    
    // POSTULACIÓN 2: Aceptada
    if (isset($ofertas[1]) && isset($ciudadanos[1])) {
        $oferta2 = $ofertas[1];
        $ciudadano2 = $ciudadanos[1];
        
        echo "   Creando postulación 2: {$ciudadano2->nombre1} {$ciudadano2->apellido1} → {$oferta2->nombre_servicio}\n";
        
        $postulacionId2 = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $oferta2->id,
            'id_tipo_postulante' => 1,
            'id_ciudadano' => $ciudadano2->id,
            'id_comunidad' => null,
            'fecha_postulacion' => '2025-01-10 14:20:00',
            'id_estado' => 3,
            'observaciones' => 'Postulación de ejemplo - Aceptada',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $postulacionesCreadas++;
        
        if (isset($requerimientos[$oferta2->id])) {
            $reqsOferta = $requerimientos[$oferta2->id]->take(3);
            foreach ($reqsOferta as $req) {
                DB::table('gup_o_postulacion_requerimientos')->insert([
                    'id_postulacion' => $postulacionId2,
                    'id_requerimiento' => $req->id,
                    'cumple' => 1,
                    'archivo_adjunto' => 'postulaciones/documentos/ejemplo_doc_' . $req->id . '.pdf',
                    'observaciones' => 'Documento verificado y aprobado',
                    'verificado_por' => 1,
                    'fecha_verificacion' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $requerimientosCreados++;
            }
        }
    }
    
    // POSTULACIÓN 3: Rechazada
    if (isset($ofertas[2]) && isset($ciudadanos[2])) {
        $oferta3 = $ofertas[2];
        $ciudadano3 = $ciudadanos[2];
        
        echo "   Creando postulación 3: {$ciudadano3->nombre1} {$ciudadano3->apellido1} → {$oferta3->nombre_servicio}\n";
        
        $postulacionId3 = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $oferta3->id,
            'id_tipo_postulante' => 1,
            'id_ciudadano' => $ciudadano3->id,
            'id_comunidad' => null,
            'fecha_postulacion' => '2025-01-05 11:45:00',
            'id_estado' => 2,
            'observaciones' => 'Postulación de ejemplo - Rechazada por no cumplir requisitos',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $postulacionesCreadas++;
        
        if (isset($requerimientos[$oferta3->id])) {
            $reqsOferta = $requerimientos[$oferta3->id]->take(3);
            $counter = 0;
            foreach ($reqsOferta as $req) {
                $cumple = $counter === 1 ? 0 : 1; // El segundo no cumple
                DB::table('gup_o_postulacion_requerimientos')->insert([
                    'id_postulacion' => $postulacionId3,
                    'id_requerimiento' => $req->id,
                    'cumple' => $cumple,
                    'archivo_adjunto' => $cumple ? 'postulaciones/documentos/ejemplo_doc_' . $req->id . '.pdf' : null,
                    'observaciones' => $cumple ? 'Documento válido' : 'Documento faltante o inválido',
                    'verificado_por' => 1,
                    'fecha_verificacion' => now(),
                    'motivo_rechazo' => $cumple ? null : 'No presenta la documentación requerida',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $requerimientosCreados++;
                $counter++;
            }
        }
    }
    
    // POSTULACIÓN 4: Pendiente
    if (isset($ofertas[3]) && isset($ciudadanos[3])) {
        $oferta4 = $ofertas[3];
        $ciudadano4 = $ciudadanos[3];
        
        echo "   Creando postulación 4: {$ciudadano4->nombre1} {$ciudadano4->apellido1} → {$oferta4->nombre_servicio}\n";
        
        $postulacionId4 = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $oferta4->id,
            'id_tipo_postulante' => 1,
            'id_ciudadano' => $ciudadano4->id,
            'id_comunidad' => null,
            'fecha_postulacion' => '2025-01-20 16:00:00',
            'id_estado' => 1,
            'observaciones' => 'Postulación de ejemplo - Pendiente de documentación',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $postulacionesCreadas++;
        
        if (isset($requerimientos[$oferta4->id])) {
            $reqsOferta = $requerimientos[$oferta4->id]->take(2);
            foreach ($reqsOferta as $req) {
                DB::table('gup_o_postulacion_requerimientos')->insert([
                    'id_postulacion' => $postulacionId4,
                    'id_requerimiento' => $req->id,
                    'cumple' => null,
                    'archivo_adjunto' => null,
                    'observaciones' => 'Pendiente de carga de documento',
                    'verificado_por' => null,
                    'fecha_verificacion' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $requerimientosCreados++;
            }
        }
    }
    
    // POSTULACIÓN 5: Aceptada con todos los requerimientos
    if (isset($ofertas[4]) && isset($ciudadanos[4])) {
        $oferta5 = $ofertas[4];
        $ciudadano5 = $ciudadanos[4];
        
        echo "   Creando postulación 5: {$ciudadano5->nombre1} {$ciudadano5->apellido1} → {$oferta5->nombre_servicio}\n";
        
        $postulacionId5 = DB::table('gup_o_postulacion_ofertas')->insertGetId([
            'id_oferta' => $oferta5->id,
            'id_tipo_postulante' => 1,
            'id_ciudadano' => $ciudadano5->id,
            'id_comunidad' => null,
            'fecha_postulacion' => '2025-01-18 09:15:00',
            'id_estado' => 3,
            'observaciones' => 'Postulación de ejemplo - Completada y aprobada',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $postulacionesCreadas++;
        
        if (isset($requerimientos[$oferta5->id])) {
            $reqsOferta = $requerimientos[$oferta5->id]->take(4);
            foreach ($reqsOferta as $req) {
                DB::table('gup_o_postulacion_requerimientos')->insert([
                    'id_postulacion' => $postulacionId5,
                    'id_requerimiento' => $req->id,
                    'cumple' => 1,
                    'archivo_adjunto' => 'postulaciones/documentos/ejemplo_doc_' . $req->id . '.pdf',
                    'observaciones' => 'Todos los documentos verificados correctamente',
                    'verificado_por' => 1,
                    'fecha_verificacion' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $requerimientosCreados++;
            }
        }
    }
    
    echo "\n3. Confirmando transacción...\n\n";
    DB::commit();
    
    echo "========================================\n";
    echo "✓ SCRIPT EJECUTADO EXITOSAMENTE\n";
    echo "========================================\n\n";
    echo "Postulaciones creadas: {$postulacionesCreadas}\n";
    echo "Requerimientos creados: {$requerimientosCreados}\n\n";
    
    // Mostrar resumen
    echo "========================================\n";
    echo "RESUMEN DE POSTULACIONES CREADAS\n";
    echo "========================================\n\n";
    
    $postulaciones = DB::table('gup_o_postulacion_ofertas as po')
        ->leftJoin('gup_ciudadanos as c', 'po.id_ciudadano', '=', 'c.id')
        ->leftJoin('gup_o_ofertas as o', 'po.id_oferta', '=', 'o.id')
        ->select(
            'po.id',
            'po.fecha_postulacion',
            DB::raw('c.`1er_nombre` as nombre1'),
            DB::raw('c.`1er_apellido` as apellido1'),
            'o.nombre_servicio as oferta',
            'po.id_estado',
            'po.observaciones'
        )
        ->where('po.observaciones', 'LIKE', '%ejemplo%')
        ->orderBy('po.fecha_postulacion', 'desc')
        ->get();
    
    foreach ($postulaciones as $p) {
        $estado = match((int)$p->id_estado) {
            1 => 'En Revisión',
            2 => 'Rechazada',
            3 => 'Aceptada',
            4 => 'Cancelada',
            default => 'Desconocido'
        };
        
        $totalReqs = DB::table('gup_o_postulacion_requerimientos')
            ->where('id_postulacion', $p->id)
            ->count();
        
        $reqsCumplidos = DB::table('gup_o_postulacion_requerimientos')
            ->where('id_postulacion', $p->id)
            ->where('cumple', 1)
            ->count();
        
        echo "ID: {$p->id}\n";
        echo "  Postulante: {$p->nombre1} {$p->apellido1}\n";
        echo "  Oferta: {$p->oferta}\n";
        echo "  Estado: {$estado}\n";
        echo "  Fecha: {$p->fecha_postulacion}\n";
        echo "  Requerimientos: {$reqsCumplidos}/{$totalReqs} cumplidos\n";
        echo "  ---\n\n";
    }
    
} catch (Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n\n";
    exit(1);
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SolicitudesComunitariasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar datos existentes para evitar duplicados
        DB::table('gup_sc_solicitudes')->delete();
        DB::table('gup_sc_estados')->delete();
        DB::table('gup_sc_categorias')->delete();
        
        // Categorías de solicitudes
        DB::table('gup_sc_categorias')->insert([
            [
                'nombre' => 'Servicios Públicos',
                'descripcion' => 'Solicitudes relacionadas con servicios públicos básicos',
                'color' => '#3b82f6',
                'icono' => 'ti-bolt',
                'activo' => true,
                'orden' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Infraestructura',
                'descripcion' => 'Obras y mejoras en infraestructura comunitaria',
                'color' => '#f59e0b',
                'icono' => 'ti-building',
                'activo' => true,
                'orden' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Seguridad',
                'descripcion' => 'Temas de seguridad ciudadana y comunitaria',
                'color' => '#ef4444',
                'icono' => 'ti-shield-check',
                'activo' => true,
                'orden' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Medio Ambiente',
                'descripcion' => 'Asuntos ambientales y de limpieza',
                'color' => '#10b981',
                'icono' => 'ti-leaf',
                'activo' => true,
                'orden' => 4,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Cultura y Deportes',
                'descripcion' => 'Actividades culturales y deportivas',
                'color' => '#8b5cf6',
                'icono' => 'ti-ball-football',
                'activo' => true,
                'orden' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Salud',
                'descripcion' => 'Servicios y atención en salud',
                'color' => '#ec4899',
                'icono' => 'ti-first-aid-kit',
                'activo' => true,
                'orden' => 6,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Educación',
                'descripcion' => 'Asuntos relacionados con educación',
                'color' => '#06b6d4',
                'icono' => 'ti-book',
                'activo' => true,
                'orden' => 7,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Otros',
                'descripcion' => 'Otras solicitudes no categorizadas',
                'color' => '#6c757d',
                'icono' => 'ti-dots',
                'activo' => true,
                'orden' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Estados de solicitudes
        DB::table('gup_sc_estados')->insert([
            [
                'nombre' => 'Recibida',
                'descripcion' => 'Solicitud recibida y en espera de revisión',
                'color' => '#6c757d',
                'es_final' => false,
                'orden' => 1,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'En Revisión',
                'descripcion' => 'La solicitud está siendo revisada',
                'color' => '#0dcaf0',
                'es_final' => false,
                'orden' => 2,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Asignada',
                'descripcion' => 'Solicitud asignada a un funcionario',
                'color' => '#0d6efd',
                'es_final' => false,
                'orden' => 3,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'En Proceso',
                'descripcion' => 'Se está trabajando en la solicitud',
                'color' => '#ffc107',
                'es_final' => false,
                'orden' => 4,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Resuelto',
                'descripcion' => 'La solicitud ha sido resuelta satisfactoriamente',
                'color' => '#198754',
                'es_final' => true,
                'orden' => 5,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Rechazada',
                'descripcion' => 'La solicitud no puede ser atendida',
                'color' => '#dc3545',
                'es_final' => true,
                'orden' => 6,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Cancelada',
                'descripcion' => 'El solicitante canceló la solicitud',
                'color' => '#adb5bd',
                'es_final' => true,
                'orden' => 7,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Obtener IDs de estados y categorías
        $estadoRecibida = DB::table('gup_sc_estados')->where('nombre', 'Recibida')->first()->id;
        $estadoEnRevision = DB::table('gup_sc_estados')->where('nombre', 'En Revisión')->first()->id;
        $estadoAsignada = DB::table('gup_sc_estados')->where('nombre', 'Asignada')->first()->id;
        $estadoEnProceso = DB::table('gup_sc_estados')->where('nombre', 'En Proceso')->first()->id;
        $estadoResuelto = DB::table('gup_sc_estados')->where('nombre', 'Resuelto')->first()->id;

        $catServicios = DB::table('gup_sc_categorias')->where('nombre', 'Servicios Públicos')->first()->id;
        $catInfraestructura = DB::table('gup_sc_categorias')->where('nombre', 'Infraestructura')->first()->id;
        $catSeguridad = DB::table('gup_sc_categorias')->where('nombre', 'Seguridad')->first()->id;
        $catMedioAmbiente = DB::table('gup_sc_categorias')->where('nombre', 'Medio Ambiente')->first()->id;
        $catCultura = DB::table('gup_sc_categorias')->where('nombre', 'Cultura y Deportes')->first()->id;
        $catSalud = DB::table('gup_sc_categorias')->where('nombre', 'Salud')->first()->id;

        // Obtener 10 ciudadanos diferentes para las solicitudes
        $ciudadanos = DB::table('gup_ciudadanos')->limit(10)->pluck('id')->toArray();
        
        if (count($ciudadanos) >= 10) {
            // Solicitudes de ejemplo con datos de Cali, Colombia
            
            // Solicitud 1 - Agua Comuna 18
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000001',
                'ciudadano_id' => $ciudadanos[0],
                'categoria_id' => $catServicios,
                'estado_id' => $estadoEnProceso,
                'asunto' => 'Falta de suministro de agua potable en Comuna 18',
                'descripcion' => 'En el barrio Meléndez de la Comuna 18, hay intermitencia en el servicio de agua potable desde hace 3 días. Afecta aproximadamente 200 familias. Se requiere intervención urgente de Emcali.',
                'ubicacion' => 'Barrio Meléndez, Comuna 18, Cali',
                'latitud' => 3.3526,
                'longitud' => -76.5322,
                'prioridad' => 'alta',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5)
            ]);

            // Solicitud 2 - Vía Comuna 2
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000002',
                'ciudadano_id' => $ciudadanos[1],
                'categoria_id' => $catInfraestructura,
                'estado_id' => $estadoAsignada,
                'asunto' => 'Reparación de vía en mal estado en Comuna 2',
                'descripcion' => 'La Calle 70 con Carrera 1 en el barrio Obrero presenta huecos profundos que ponen en riesgo la movilidad de vehículos y peatones. Se solicita bacheo y mantenimiento vial.',
                'ubicacion' => 'Calle 70 con Carrera 1, Barrio Obrero, Comuna 2',
                'latitud' => 3.4372,
                'longitud' => -76.5225,
                'prioridad' => 'media',
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(2)
            ]);

            // Solicitud 3 - Alumbrado Comuna 21
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000003',
                'ciudadano_id' => $ciudadanos[2],
                'categoria_id' => $catSeguridad,
                'estado_id' => $estadoEnRevision,
                'asunto' => 'Solicitud de alumbrado público en Comuna 21',
                'descripcion' => 'El sector de La Primavera en Comuna 21 carece de iluminación adecuada en varias cuadras, lo que genera inseguridad nocturna. Se requiere instalación de luminarias LED.',
                'ubicacion' => 'Barrio La Primavera, Comuna 21, Cali',
                'latitud' => 3.3769,
                'longitud' => -76.4895,
                'prioridad' => 'alta',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(1)
            ]);

            // Solicitud 4 - Escombros Comuna 15 (RESUELTA)
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000004',
                'ciudadano_id' => $ciudadanos[3],
                'categoria_id' => $catMedioAmbiente,
                'estado_id' => $estadoResuelto,
                'asunto' => 'Recolección de escombros en Comuna 15',
                'descripcion' => 'En el barrio Ciudad Córdoba hay acumulación de escombros en la esquina de Calle 52 con Carrera 2A que generan problemas de salubridad. Se solicita recolección urgente.',
                'ubicacion' => 'Calle 52 con Carrera 2A, Ciudad Córdoba, Comuna 15',
                'latitud' => 3.4123,
                'longitud' => -76.5412,
                'prioridad' => 'media',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDay(),
                'fecha_cierre' => now()->subDay(),
                'observaciones_cierre' => 'Recolección realizada exitosamente por cuadrilla de EMCALI'
            ]);

            // Solicitud 5 - Cancha Comuna 13
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000005',
                'ciudadano_id' => $ciudadanos[4],
                'categoria_id' => $catCultura,
                'estado_id' => $estadoRecibida,
                'asunto' => 'Solicitud de cancha deportiva en Comuna 13',
                'descripcion' => 'La comunidad del barrio Marroquín II solicita la construcción o adecuación de una cancha multifuncional para actividades deportivas juveniles. Actualmente no hay espacios recreativos en el sector.',
                'ubicacion' => 'Barrio Marroquín II, Comuna 13, Cali',
                'latitud' => 3.4098,
                'longitud' => -76.5015,
                'prioridad' => 'baja',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2)
            ]);

            // Solicitud 6 - Fumigación Comuna 6
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000006',
                'ciudadano_id' => $ciudadanos[5],
                'categoria_id' => $catSalud,
                'estado_id' => $estadoEnProceso,
                'asunto' => 'Fumigación contra mosquitos en Comuna 6',
                'descripcion' => 'El barrio El Guabal presenta proliferación de mosquitos debido a aguas estancadas. Se requiere fumigación preventiva por parte de Secretaría de Salud para evitar enfermedades como dengue y zika.',
                'ubicacion' => 'Barrio El Guabal, Comuna 6, Cali',
                'latitud' => 3.4301,
                'longitud' => -76.5189,
                'prioridad' => 'urgente',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(1)
            ]);

            // Solicitud 7 - Andén Comuna 1
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000007',
                'ciudadano_id' => $ciudadanos[6],
                'categoria_id' => $catInfraestructura,
                'estado_id' => $estadoEnRevision,
                'asunto' => 'Construcción de andén peatonal en Comuna 1',
                'descripcion' => 'En la Carrera 4 del barrio San Pascual no existe andén peatonal, obligando a los peatones a transitar por la vía vehicular con alto riesgo de accidentes. Se solicita construcción de andén.',
                'ubicacion' => 'Carrera 4, Barrio San Pascual, Comuna 1',
                'latitud' => 3.4501,
                'longitud' => -76.5311,
                'prioridad' => 'media',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(3)
            ]);

            // Solicitud 8 - Fuga Gas Comuna 17 (RESUELTA)
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000008',
                'ciudadano_id' => $ciudadanos[7],
                'categoria_id' => $catServicios,
                'estado_id' => $estadoResuelto,
                'asunto' => 'Fuga de gas en Comuna 17',
                'descripcion' => 'Reporte de fuga de gas en la red pública en la Calle 25 con Carrera 66 del barrio Lido. Se atendió de emergencia por parte de Gases de Occidente.',
                'ubicacion' => 'Calle 25 con Carrera 66, Barrio Lido, Comuna 17',
                'latitud' => 3.3945,
                'longitud' => -76.5456,
                'prioridad' => 'urgente',
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(7),
                'fecha_cierre' => now()->subDays(7),
                'observaciones_cierre' => 'Fuga reparada. Red sellada y verificada'
            ]);

            // Solicitud 9 - Poda árboles Comuna 19
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000009',
                'ciudadano_id' => $ciudadanos[8],
                'categoria_id' => $catMedioAmbiente,
                'estado_id' => $estadoAsignada,
                'asunto' => 'Poda de árboles en riesgo Comuna 19',
                'descripcion' => 'Varios árboles en el barrio El Refugio presentan ramas secas en riesgo de caída sobre viviendas y cables eléctricos. Se requiere poda técnica urgente.',
                'ubicacion' => 'Barrio El Refugio, Comuna 19, Cali',
                'latitud' => 3.3812,
                'longitud' => -76.5201,
                'prioridad' => 'alta',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDay()
            ]);

            // Solicitud 10 - Reductores Comuna 22
            DB::table('gup_sc_solicitudes')->insert([
                'numero_solicitud' => 'SC-2025-000010',
                'ciudadano_id' => $ciudadanos[9],
                'categoria_id' => $catSeguridad,
                'estado_id' => $estadoRecibida,
                'asunto' => 'Instalación de reductores de velocidad Comuna 22',
                'descripcion' => 'La Calle 5 del barrio Montebello tiene alto flujo vehicular y exceso de velocidad, poniendo en riesgo a escolares. Se solicita instalación de reductores de velocidad (policías acostados).',
                'ubicacion' => 'Calle 5, Barrio Montebello, Comuna 22',
                'latitud' => 3.3654,
                'longitud' => -76.5123,
                'prioridad' => 'media',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay()
            ]);
        }
    }
}

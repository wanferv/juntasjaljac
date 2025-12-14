<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProyectoComunitario;
use App\Models\ProyectoCategoria;
use App\Models\Junta;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProyectosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener un usuario existente
        $usuario = User::first();
        
        if (!$usuario) {
            $this->command->warn('No hay usuarios en la base de datos. Crea un usuario primero.');
            return;
        }

        // Obtener juntas y categorías existentes
        $juntas = Junta::limit(10)->get();
        
        if ($juntas->isEmpty()) {
            $this->command->warn('No hay juntas en la base de datos. Ejecuta el seeder de juntas primero.');
            return;
        }

        $categorias = ProyectoCategoria::all();

        if ($categorias->isEmpty()) {
            $this->command->warn('No hay categorías de proyectos. Ejecuta el seeder de categorías primero.');
            return;
        }

        $this->command->info('Creando proyectos de ejemplo...');

        $proyectos = [
            [
                'titulo' => 'Construcción de Parque Infantil Comunitario',
                'descripcion' => 'Proyecto para la construcción de un parque infantil moderno y seguro en el barrio Las Flores. El parque contará con juegos infantiles certificados, zonas verdes, bancas, iluminación LED y caminos peatonales accesibles. Actualmente el barrio no cuenta con espacios recreativos apropiados para la población infantil.',
                'objetivo' => 'Construir un parque infantil comunitario que brinde un espacio seguro, inclusivo y sostenible para la recreación y el desarrollo integral de los niños y niñas del barrio, promoviendo la convivencia y la cohesión social.',
                'ubicacion' => 'Calle 45 Sur # 12-34, Barrio Las Flores',
                'presupuesto_estimado' => 85500000,
                'fecha_inicio' => '2025-01-15',
                'fecha_fin_estimada' => '2025-06-30',
                'beneficiarios_estimados' => 450,
                'responsable_nombre' => 'María Fernanda Rodríguez Gómez',
                'responsable_contacto' => '300-456-7890',
                'estado' => 'aprobado',
                'prioridad' => 'alta',
                'categorias' => ['Infraestructura', 'Deporte y Recreación', 'Infancia y Juventud']
            ],
            [
                'titulo' => 'Mejoramiento de Vías Peatonales',
                'descripcion' => 'Proyecto de pavimentación y mejoramiento de las vías peatonales principales del barrio San José. Incluye la construcción de andenes, rampas para personas con movilidad reducida, señalización e iluminación. Las vías actuales presentan deterioro significativo que dificulta la movilidad de los residentes.',
                'objetivo' => 'Mejorar la infraestructura vial peatonal del barrio garantizando accesibilidad universal, seguridad y calidad en los desplazamientos de todos los habitantes, especialmente personas con discapacidad y adultos mayores.',
                'ubicacion' => 'Carreras 10 a 15, Calles 20 a 25, Barrio San José',
                'presupuesto_estimado' => 120000000,
                'fecha_inicio' => '2025-02-01',
                'fecha_fin_estimada' => '2025-08-31',
                'beneficiarios_estimados' => 800,
                'responsable_nombre' => 'Carlos Andrés Pérez Martínez',
                'responsable_contacto' => '301-567-8901',
                'estado' => 'planificacion',
                'prioridad' => 'alta',
                'categorias' => ['Infraestructura', 'Movilidad']
            ],
            [
                'titulo' => 'Programa de Alfabetización Digital para Adultos Mayores',
                'descripcion' => 'Programa educativo dirigido a adultos mayores de 60 años para enseñar el uso básico de computadores, smartphones, internet y redes sociales. Se realizarán talleres semanales de 2 horas durante 6 meses en el salón comunal. El objetivo es reducir la brecha digital y promover la inclusión tecnológica.',
                'objetivo' => 'Capacitar a 50 adultos mayores en el uso de tecnologías digitales básicas, mejorando su calidad de vida, autonomía y conexión con sus familias a través de herramientas tecnológicas modernas.',
                'ubicacion' => 'Salón Comunal, Barrio Centro',
                'presupuesto_estimado' => 15000000,
                'fecha_inicio' => '2025-03-01',
                'fecha_fin_estimada' => '2025-08-31',
                'beneficiarios_estimados' => 50,
                'responsable_nombre' => 'Ana María López Díaz',
                'responsable_contacto' => '302-678-9012',
                'estado' => 'aprobado',
                'prioridad' => 'media',
                'categorias' => ['Educación', 'Tecnología', 'Adulto Mayor']
            ],
            [
                'titulo' => 'Instalación de Cámaras de Seguridad Comunitaria',
                'descripcion' => 'Proyecto de instalación de 20 cámaras de seguridad en puntos estratégicos del barrio El Progreso. El sistema incluirá cámaras con visión nocturna, grabación continua por 30 días y centro de monitoreo en la sede comunal. La comunidad reporta aumento de hurtos en los últimos 6 meses.',
                'objetivo' => 'Reducir los índices de inseguridad en el barrio mediante un sistema de videovigilancia comunitario que permita monitoreo en tiempo real y apoyo a las autoridades en la prevención y esclarecimiento de delitos.',
                'ubicacion' => 'Barrio El Progreso - Puntos estratégicos',
                'presupuesto_estimado' => 45000000,
                'fecha_inicio' => '2025-01-20',
                'fecha_fin_estimada' => '2025-03-31',
                'beneficiarios_estimados' => 600,
                'responsable_nombre' => 'Jorge Luis Ramírez Castro',
                'responsable_contacto' => '303-789-0123',
                'estado' => 'en_ejecucion',
                'prioridad' => 'critica',
                'categorias' => ['Seguridad', 'Tecnología']
            ],
            [
                'titulo' => 'Huerta Comunitaria Urbana',
                'descripcion' => 'Creación de una huerta comunitaria en lote baldío de 500 m². El proyecto incluye preparación del terreno, construcción de camas de cultivo elevadas, sistema de riego por goteo, herramientas y capacitación en agricultura urbana. Se cultivarán hortalizas, plantas aromáticas y medicinales para consumo de las familias participantes.',
                'objetivo' => 'Promover la seguridad alimentaria, el uso productivo de espacios urbanos y la cohesión comunitaria a través de la agricultura urbana sostenible, beneficiando a 30 familias del barrio con alimentos frescos y saludables.',
                'ubicacion' => 'Calle 30 # 8-45, Barrio Verde',
                'presupuesto_estimado' => 20000000,
                'fecha_inicio' => '2025-02-15',
                'fecha_fin_estimada' => '2025-05-31',
                'beneficiarios_estimados' => 120,
                'responsable_nombre' => 'Rosa Elena Díaz Moreno',
                'responsable_contacto' => '304-890-1234',
                'estado' => 'aprobado',
                'prioridad' => 'media',
                'categorias' => ['Medio Ambiente', 'Seguridad Alimentaria', 'Desarrollo Comunitario']
            ],
            [
                'titulo' => 'Ampliación y Dotación del Salón Comunal',
                'descripcion' => 'Proyecto de ampliación del salón comunal existente, aumentando su capacidad de 50 a 100 personas. Incluye construcción de baños accesibles, cocina comunitaria, sistema de sonido, aires acondicionados, sillas y mesas. El salón actual es insuficiente para las actividades y eventos de la comunidad.',
                'objetivo' => 'Mejorar la infraestructura comunitaria ampliando y dotando el salón comunal para ofrecer un espacio digno, cómodo y funcional que permita realizar eventos, reuniones, capacitaciones y actividades culturales de la comunidad.',
                'ubicacion' => 'Carrera 8 # 15-20, Barrio La Unión',
                'presupuesto_estimado' => 95000000,
                'fecha_inicio' => '2025-04-01',
                'fecha_fin_estimada' => '2025-10-31',
                'beneficiarios_estimados' => 1200,
                'responsable_nombre' => 'Pedro Antonio Gómez Silva',
                'responsable_contacto' => '305-901-2345',
                'estado' => 'planificacion',
                'prioridad' => 'alta',
                'categorias' => ['Infraestructura', 'Desarrollo Comunitario']
            ],
            [
                'titulo' => 'Programa de Refuerzo Escolar para Niños',
                'descripcion' => 'Programa educativo de apoyo escolar para niños de primaria con dificultades académicas. Se ofrecerán clases de refuerzo en matemáticas, español, ciencias e inglés, 3 veces por semana. Incluye material didáctico, refrigerios y transporte para los niños. Docentes voluntarios y estudiantes universitarios serán los tutores.',
                'objetivo' => 'Mejorar el rendimiento académico de 40 niños en situación de vulnerabilidad educativa mediante un programa de refuerzo escolar personalizado que reduzca la deserción y promueva la permanencia en el sistema educativo.',
                'ubicacion' => 'Salón Comunal Barrio Esperanza',
                'presupuesto_estimado' => 12000000,
                'fecha_inicio' => '2025-02-10',
                'fecha_fin_estimada' => '2025-11-30',
                'beneficiarios_estimados' => 40,
                'responsable_nombre' => 'Liliana Patricia Herrera Soto',
                'responsable_contacto' => '306-012-3456',
                'estado' => 'en_ejecucion',
                'prioridad' => 'alta',
                'categorias' => ['Educación', 'Infancia y Juventud']
            ],
            [
                'titulo' => 'Reforestación de Zona Verde Comunal',
                'descripcion' => 'Proyecto de reforestación de zona verde comunal de 2 hectáreas actualmente degradada. Se plantarán 500 árboles nativos, se crearán senderos ecológicos, bancas con material reciclado y señalización educativa ambiental. Incluye jornadas de sensibilización ambiental con la comunidad.',
                'objetivo' => 'Recuperar y restaurar la zona verde comunal mediante la siembra de árboles nativos, generando un pulmón verde para el barrio, mejorando la calidad del aire y creando un espacio de esparcimiento y educación ambiental.',
                'ubicacion' => 'Zona Verde Comunal, Barrio Los Pinos',
                'presupuesto_estimado' => 35000000,
                'fecha_inicio' => '2025-03-15',
                'fecha_fin_estimada' => '2025-07-31',
                'beneficiarios_estimados' => 950,
                'responsable_nombre' => 'Diego Fernando Castro Ruiz',
                'responsable_contacto' => '307-123-4567',
                'estado' => 'planificacion',
                'prioridad' => 'media',
                'categorias' => ['Medio Ambiente', 'Deporte y Recreación']
            ],
            [
                'titulo' => 'Centro de Acopio y Reciclaje Comunitario',
                'descripcion' => 'Implementación de centro de acopio para separación y clasificación de residuos reciclables (papel, cartón, plástico, vidrio, metal). El proyecto incluye construcción de bodega, compra de contenedores, báscula, capacitación en separación de residuos y creación de ruta de recolección selectiva. Los recursos generados se reinvertirán en proyectos comunitarios.',
                'objetivo' => 'Promover la cultura del reciclaje en el barrio mediante un centro de acopio que permita la correcta disposición de residuos, generación de ingresos para la comunidad y contribución a la sostenibilidad ambiental del territorio.',
                'ubicacion' => 'Lote comunal, Calle 50 # 20-10, Barrio Ecológico',
                'presupuesto_estimado' => 28000000,
                'fecha_inicio' => '2025-05-01',
                'fecha_fin_estimada' => '2025-09-30',
                'beneficiarios_estimados' => 700,
                'responsable_nombre' => 'Sandra Milena Torres Vargas',
                'responsable_contacto' => '308-234-5678',
                'estado' => 'planificacion',
                'prioridad' => 'media',
                'categorias' => ['Medio Ambiente', 'Desarrollo Económico']
            ],
            [
                'titulo' => 'Escuela de Fútbol Infantil Comunitaria',
                'descripcion' => 'Creación de escuela de fútbol gratuita para niños y niñas de 6 a 14 años. Se realizarán entrenamientos 3 veces por semana en la cancha comunal. El proyecto incluye compra de uniformes, balones, conos, arcos portátiles y contratación de dos entrenadores certificados. Se priorizarán niños en situación de vulnerabilidad.',
                'objetivo' => 'Ofrecer un espacio deportivo y formativo que promueva valores, disciplina, trabajo en equipo y actividad física en niños del barrio, alejándolos de situaciones de riesgo y fortaleciendo su desarrollo integral.',
                'ubicacion' => 'Cancha Comunal, Barrio Deportivo',
                'presupuesto_estimado' => 18000000,
                'fecha_inicio' => '2025-02-01',
                'fecha_fin_estimada' => '2025-12-31',
                'beneficiarios_estimados' => 60,
                'responsable_nombre' => 'Andrés Felipe Moreno Ortiz',
                'responsable_contacto' => '309-345-6789',
                'estado' => 'aprobado',
                'prioridad' => 'media',
                'categorias' => ['Deporte y Recreación', 'Infancia y Juventud']
            ]
        ];

        foreach ($proyectos as $index => $proyectoData) {
            // Asignar junta aleatoria
            $junta = $juntas->random();

            // Extraer categorías
            $categoriasNombres = $proyectoData['categorias'];
            unset($proyectoData['categorias']);

            // Agregar campos adicionales
            $proyectoData['id_junta'] = $junta->id;
            $proyectoData['created_by'] = $usuario->id;

            // Crear proyecto
            $proyecto = ProyectoComunitario::create($proyectoData);

            // Asociar categorías
            foreach ($categoriasNombres as $nombreCategoria) {
                $categoria = $categorias->where('nombre', $nombreCategoria)->first();
                if ($categoria) {
                    $proyecto->categorias()->attach($categoria->id);
                }
            }

            $this->command->info("✓ Proyecto creado: {$proyectoData['titulo']}");
        }

        $this->command->info('');
        $this->command->info('✅ Seeder de proyectos completado exitosamente!');
        $this->command->info("📊 Total de proyectos creados: " . count($proyectos));
    }
}

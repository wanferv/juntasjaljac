<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnalyticsSnapshot;
use App\Models\Ciudadano;
use Carbon\Carbon;

class AnalyticsSnapshotSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener 50 ciudadanos aleatorios para generarles historia
        $ciudadanos = Ciudadano::inRandomOrder()->limit(50)->get();

        foreach ($ciudadanos as $ciudadano) {
            // Generar historia para los últimos 12 meses
            for ($i = 12; $i >= 0; $i--) {
                $fecha = Carbon::now()->subMonths($i)->startOfMonth();
                
                // Simular una tendencia (mejorando o empeorando ligeramente)
                // Base scores aleatorios pero consistentes para el mismo ciudadano
                $baseSalud = rand(40, 90);
                $baseVivienda = rand(30, 95);
                $baseEducacion = rand(20, 80);
                $baseAlimentacion = rand(50, 100);
                $baseEmpleo = rand(0, 100); // Empleo es más volátil

                // Añadir variación mensual pequeña (-5 a +5)
                $scoreSalud = max(0, min(100, $baseSalud + rand(-5, 5)));
                $scoreVivienda = max(0, min(100, $baseVivienda + rand(-2, 2))); // Vivienda es más estable
                $scoreEducacion = max(0, min(100, $baseEducacion + rand(-1, 5))); // Educación tiende a subir
                $scoreAlimentacion = max(0, min(100, $baseAlimentacion + rand(-10, 10)));
                $scoreEmpleo = max(0, min(100, $baseEmpleo + rand(-20, 20)));

                // Calcular ICV Total (Promedio simple por ahora)
                $icvTotal = ($scoreSalud + $scoreVivienda + $scoreEducacion + $scoreAlimentacion + $scoreEmpleo) / 5;

                AnalyticsSnapshot::create([
                    'id_ciudadano' => $ciudadano->id,
                    'score_salud' => $scoreSalud,
                    'score_vivienda' => $scoreVivienda,
                    'score_educacion' => $scoreEducacion,
                    'score_alimentacion' => $scoreAlimentacion,
                    'score_empleo' => $scoreEmpleo,
                    'icv_total' => $icvTotal,
                    'fecha_corte' => $fecha,
                ]);
            }
        }
    }
}

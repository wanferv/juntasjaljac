<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeriodosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $currentYear = $now->year;
        
        $periodos = [
            // Periodo actual (4 años desde 2023)
            [
                'nombre' => 'Periodo 2023-2027',
                'fecha_inicio' => '2023-01-01',
                'fecha_fin' => '2027-12-31',
                'estado' => 'activo',
                'created_at' => $now,
                'updated_at' => $now
            ],
            // Periodo anterior
            [
                'nombre' => 'Periodo 2019-2023',
                'fecha_inicio' => '2019-01-01',
                'fecha_fin' => '2023-12-31',
                'estado' => 'cerrado',
                'created_at' => $now,
                'updated_at' => $now
            ],
        ];

        DB::table('gup_periodos')->insert($periodos);

        $this->command->info('✓ Periodos creados exitosamente');
    }
}

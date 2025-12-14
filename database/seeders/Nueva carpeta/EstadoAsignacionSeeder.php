<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EstadoAsignacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        $estados = [
            [
                'name' => 'Asignada',
                'descripcion' => 'La ayuda ha sido asignada al beneficiario pero aún no ha iniciado el proceso de entrega',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'En Proceso',
                'descripcion' => 'La entrega de la ayuda está en progreso',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Completada',
                'descripcion' => 'La ayuda ha sido entregada completamente al beneficiario',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Cancelada',
                'descripcion' => 'La asignación ha sido cancelada por alguna razón',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Suspendida',
                'descripcion' => 'La asignación está temporalmente suspendida',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Rechazada',
                'descripcion' => 'La asignación fue rechazada por el beneficiario o por validación',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ];

        DB::table('gup_o_estados_asignacion')->insert($estados);

        $this->command->info('✅ Estados de asignación creados exitosamente');
        $this->command->info('📊 Total de estados: ' . count($estados));
    }
}

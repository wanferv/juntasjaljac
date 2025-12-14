<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadosOfertasSeeder extends Seeder
{
    /**
     * Ejecutar el seeder para crear estados de ofertas
     */
    public function run(): void
    {
        // Verificar si ya existen datos
        if (DB::table('gup_o_estados_ofertas')->count() > 0) {
            $this->command->info('Los estados de ofertas ya existen, omitiendo...');
            return;
        }

        $estados = [
            [
                'id' => 1,
                'name' => 'Activo',
                'descripcion' => 'Oferta activa y disponible para postulaciones'
            ],
            [
                'id' => 2,
                'name' => 'Inactivo',
                'descripcion' => 'Oferta temporalmente inactiva'
            ],
            [
                'id' => 3,
                'name' => 'Finalizado',
                'descripcion' => 'Oferta finalizada, no acepta más postulaciones'
            ],
            [
                'id' => 4,
                'name' => 'Suspendido',
                'descripcion' => 'Oferta suspendida por decisión administrativa'
            ],
            [
                'id' => 5,
                'name' => 'Eliminado',
                'descripcion' => 'Oferta eliminada del sistema'
            ]
        ];

        DB::table('gup_o_estados_ofertas')->insert($estados);

        $this->command->info('Estados de ofertas creados exitosamente.');
    }
}
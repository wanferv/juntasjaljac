<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JuntasCaliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $juntas = [
            [
                'name' => 'JAC Barrio San Antonio',
                'id_tipo_junta' => 2, // JAC
                'direccion' => 'Calle 2 # 4-56',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 3,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 1,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4500',
                'log' => '-76.5400',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'JAC Barrio El Peñón',
                'id_tipo_junta' => 2, // JAC
                'direccion' => 'Carrera 3 Oeste # 2-10',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 3,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 1,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4520',
                'log' => '-76.5450',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'JAL Comuna 19',
                'id_tipo_junta' => 1, // JAL
                'direccion' => 'Calle 5 # 60-20',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 19,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 2,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4200',
                'log' => '-76.5500',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'JAC Barrio Granada',
                'id_tipo_junta' => 2, // JAC
                'direccion' => 'Avenida 9 Norte # 15-30',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 2,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 1,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4600',
                'log' => '-76.5350',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'JAC Barrio Versalles',
                'id_tipo_junta' => 2, // JAC
                'direccion' => 'Avenida 4 Norte # 20-10',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 2,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 1,
                'id_estado_junta' => 2, // Inactiva
                'lat' => '3.4650',
                'log' => '-76.5300',
                'created_at' => $now,
                'updated_at' => $now,
            ],
             [
                'name' => 'JAC Barrio Siloé',
                'id_tipo_junta' => 2, // JAC
                'direccion' => 'Calle 1 # 50-10',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 20,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 2,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4300',
                'log' => '-76.5600',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'JAL Comuna 2',
                'id_tipo_junta' => 1, // JAL
                'direccion' => 'Avenida 6 Norte # 25-10',
                'id_ciudad' => 886, // Cali
                'id_comuna' => 2,
                'id_barrio' => null,
                'id_vereda' => null,
                'id_corregimiento' => null,
                'id_zona' => null,
                'id_localidad' => 1,
                'id_estado_junta' => 1, // Activa
                'lat' => '3.4700',
                'log' => '-76.5250',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('gj_ju_juntas')->insert($juntas);
    }
}

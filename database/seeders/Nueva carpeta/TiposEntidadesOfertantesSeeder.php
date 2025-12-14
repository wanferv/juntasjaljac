<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposEntidadesOfertantesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            ['id' => 1, 'tipo' => 'Entidad territorial'],
            ['id' => 2, 'tipo' => 'Entidad nacional'],
            ['id' => 3, 'tipo' => 'Universidad pública'],
            ['id' => 4, 'tipo' => 'ONG']
        ];

        DB::table('gup_o_tipos_entidades_ofertantes')->insertOrIgnore($tipos);
        
        $this->command->info('✅ Tipos de entidades ofertantes insertados correctamente');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProyectoCategoria;

class ProyectoCategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Infraestructura',
                'descripcion' => 'Proyectos relacionados con construcción y mejoramiento de infraestructura comunitaria',
                'icono' => 'building',
                'color' => '#206bc4',
                'activo' => true
            ],
            [
                'nombre' => 'Educación',
                'descripcion' => 'Proyectos educativos y de formación comunitaria',
                'icono' => 'school',
                'color' => '#4299e1',
                'activo' => true
            ],
            [
                'nombre' => 'Salud',
                'descripcion' => 'Proyectos de salud y bienestar comunitario',
                'icono' => 'heart-plus',
                'color' => '#d63939',
                'activo' => true
            ],
            [
                'nombre' => 'Medio Ambiente',
                'descripcion' => 'Proyectos ambientales y de sostenibilidad',
                'icono' => 'leaf',
                'color' => '#2fb344',
                'activo' => true
            ],
            [
                'nombre' => 'Deporte y Recreación',
                'descripcion' => 'Proyectos deportivos y recreativos',
                'icono' => 'ball-football',
                'color' => '#f76707',
                'activo' => true
            ],
            [
                'nombre' => 'Cultura',
                'descripcion' => 'Proyectos culturales y artísticos',
                'icono' => 'palette',
                'color' => '#ae3ec9',
                'activo' => true
            ],
            [
                'nombre' => 'Seguridad',
                'descripcion' => 'Proyectos de seguridad y convivencia ciudadana',
                'icono' => 'shield-check',
                'color' => '#f59f00',
                'activo' => true
            ],
            [
                'nombre' => 'Servicios Públicos',
                'descripcion' => 'Proyectos relacionados con servicios públicos básicos',
                'icono' => 'droplet',
                'color' => '#0054a6',
                'activo' => true
            ],
            [
                'nombre' => 'Desarrollo Económico',
                'descripcion' => 'Proyectos de emprendimiento y desarrollo económico local',
                'icono' => 'chart-line',
                'color' => '#00b341',
                'activo' => true
            ],
            [
                'nombre' => 'Tecnología',
                'descripcion' => 'Proyectos de innovación y tecnología comunitaria',
                'icono' => 'device-laptop',
                'color' => '#5c7cfa',
                'activo' => true
            ]
        ];

        foreach ($categorias as $categoria) {
            ProyectoCategoria::updateOrCreate(
                ['nombre' => $categoria['nombre']],
                $categoria
            );
        }
    }
}

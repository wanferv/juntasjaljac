<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContratoDocumento;
use App\Models\User;

class ContratoInteligenteDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userAdmin = User::first(); // Asumimos que existe al menos un usuario

        // Contrato 1: Aprobación Automática por Multi-Firma
        ContratoDocumento::create([
            'name' => 'Aprobación Automática - 3 Firmas',
            'descripcion' => 'Cuando un documento reciba 3 firmas digitales, se aprueba automáticamente',
            'id_tipo_contrato' => 2, // Validación Multi-Firma
            'condiciones' => [
                [
                    'tipo' => 'min_firmas',
                    'valor' => 3,
                    'descripcion' => 'Mínimo 3 firmas digitales requeridas'
                ]
            ],
            'acciones' => [
                [
                    'tipo' => 'cambiar_estado',
                    'valor' => 4, // Estado: Aprobado
                    'descripcion' => 'Cambiar estado a Aprobado'
                ],
                [
                    'tipo' => 'enviar_notificacion',
                    'valor' => [
                        'usuarios' => [$userAdmin->id],
                        'mensaje' => 'Documento aprobado automáticamente por contrato inteligente'
                    ],
                    'descripcion' => 'Notificar al administrador'
                ]
            ],
            'activo' => true,
            'prioridad' => 1,
            'id_user_creador' => $userAdmin->id,
        ]);

        // Contrato 2: Vencimiento Automático de Documentos
        ContratoDocumento::create([
            'name' => 'Vencimiento Automático - 365 días',
            'descripcion' => 'Marca documentos como vencidos después de 1 año de su creación',
            'id_tipo_contrato' => 3, // Vencimiento Automático
            'condiciones' => [
                [
                    'tipo' => 'dias_desde_creacion',
                    'valor' => 365,
                    'descripcion' => 'Más de 365 días desde creación'
                ]
            ],
            'acciones' => [
                [
                    'tipo' => 'marcar_vencido',
                    'descripcion' => 'Marcar documento como vencido'
                ],
                [
                    'tipo' => 'enviar_notificacion',
                    'valor' => [
                        'usuarios' => [$userAdmin->id],
                        'mensaje' => 'Documento vencido automáticamente por contrato inteligente'
                    ],
                    'descripcion' => 'Notificar vencimiento'
                ]
            ],
            'activo' => true,
            'prioridad' => 2,
            'id_user_creador' => $userAdmin->id,
        ]);

        // Contrato 3: Validación por Tipo de Documento
        ContratoDocumento::create([
            'name' => 'Aprobación Inmediata - Documentos Tipo 1',
            'descripcion' => 'Aprueba automáticamente documentos de tipo 1 al ser creados',
            'id_tipo_contrato' => 1, // Aprobación Automática
            'condiciones' => [
                [
                    'tipo' => 'tipo_documento',
                    'valor' => [1], // Array de IDs de tipos permitidos
                    'descripcion' => 'Solo documentos tipo 1'
                ]
            ],
            'acciones' => [
                [
                    'tipo' => 'cambiar_estado',
                    'valor' => 4, // Aprobado
                    'descripcion' => 'Aprobar automáticamente'
                ],
                [
                    'tipo' => 'generar_reporte',
                    'descripcion' => 'Generar reporte de aprobación'
                ]
            ],
            'activo' => false, // Desactivado por defecto
            'prioridad' => 3,
            'id_user_creador' => $userAdmin->id,
        ]);
    }
}

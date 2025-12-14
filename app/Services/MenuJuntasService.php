<?php

namespace App\Services;

use App\Models\Junta;
use App\Models\AccesoJunta;
use App\Models\TipoJunta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class MenuJuntasService
{
    /**
     * Obtiene las opciones de menú disponibles para el usuario actual.
     *
     * @return array
     */
    public function getMenuOptions()
    {
        $user = Auth::user();
        $options = [];

        // Obtener todos los tipos de juntas para generar las opciones base
        // Asumimos que existen tipos con ID 1 (JAL) y 2 (JAC) como indica el requerimiento
        $tiposJuntas = TipoJunta::all();

        foreach ($tiposJuntas as $tipo) {
            $permission = "menu_juntas_{$tipo->id}.view_all";
            $canViewAll = $user->can($permission);
            
            $juntasIds = [];
            $hasAccess = false;

            if ($canViewAll) {
                $hasAccess = true;
                // Si tiene permiso de ver todo, no necesitamos filtrar por IDs específicos aquí,
                // pero para el conteo o listado posterior sí.
            } else {
                // Verificar acceso a través de la tabla gj_ju_acceso_ajuntas
                $juntasIds = AccesoJunta::where('id_user', $user->id)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->whereHas('junta', function (Builder $query) use ($tipo) {
                        $query->where('id_tipo_junta', $tipo->id);
                    })
                    ->pluck('id_junta')
                    ->toArray();

                if (!empty($juntasIds)) {
                    $hasAccess = true;
                }
            }

            if ($hasAccess) {
                $options[] = [
                    'id_tipo_junta' => $tipo->id,
                    'nombre' => $tipo->name,
                    'view_all' => $canViewAll,
                    'juntas_ids' => $juntasIds, // Si view_all es false, solo puede ver estas
                ];
            }
        }

        return $options;
    }

    /**
     * Obtiene las juntas permitidas para un tipo específico.
     *
     * @param int $tipoJuntaId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getJuntasForType($tipoJuntaId)
    {
        $user = Auth::user();
        $permission = "menu_juntas_{$tipoJuntaId}.view_all";

        $query = Junta::where('id_tipo_junta', $tipoJuntaId)
                      ->with(['tipoJunta', 'ciudad', 'comuna', 'barrio']); // Eager loading básico

        if ($user->can($permission)) {
            return $query->get();
        }

        // Si no tiene permiso global, filtrar por acceso en gj_ju_acceso_ajuntas
        $juntasIds = AccesoJunta::where('id_user', $user->id)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->pluck('id_junta')
            ->toArray();
        
        if (!empty($juntasIds)) {
            return $query->whereIn('id', $juntasIds)->get();
        }

        return collect([]);
    }
}

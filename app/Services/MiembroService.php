<?php

namespace App\Services;

use App\Models\Miembro;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class MiembroService
{
    public function listar($filters = [], $perPage = 15)
    {
        $query = Miembro::with(['ciudadano', 'junta', 'estado', 'tipoMiembro']);

        // Filtro por junta (acepta tanto junta_id como id_junta)
        if (!empty($filters['junta_id'])) {
            $query->where('id_junta', $filters['junta_id']);
        } elseif (!empty($filters['id_junta'])) {
            $query->where('id_junta', $filters['id_junta']);
        }

        // Filtro por estado (acepta tanto estado_id como id_estado_miembro)
        if (!empty($filters['estado_id'])) {
            $query->where('id_estado_miembro', $filters['estado_id']);
        } elseif (!empty($filters['id_estado_miembro'])) {
            $query->where('id_estado_miembro', $filters['id_estado_miembro']);
        }

        // Filtro de búsqueda general
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->whereHas('ciudadano', function($subQ) use ($search) {
                    $subQ->where('numero_identificacion', 'like', "%{$search}%")
                         ->orWhere('1er_nombre', 'like', "%{$search}%")
                         ->orWhere('2do_nombre', 'like', "%{$search}%")
                         ->orWhere('1er_apellido', 'like', "%{$search}%")
                         ->orWhere('2do_apellido', 'like', "%{$search}%");
                })
                ->orWhereHas('junta', function($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%");
                });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function crear(array $data)
    {
        DB::beginTransaction();
        try {
            // Mapear id_estado a id_estado_miembro si viene del request
            if (isset($data['id_estado']) && !isset($data['id_estado_miembro'])) {
                $data['id_estado_miembro'] = $data['id_estado'];
            }

            // Establecer fecha de inscripción si no viene
            if (empty($data['fecha_inscripcion'])) {
                $data['fecha_inscripcion'] = now();
            }

            // Manejo de archivos
            if (isset($data['anexo_cedula']) && $data['anexo_cedula'] instanceof \Illuminate\Http\UploadedFile) {
                $path = $data['anexo_cedula']->store('documentos/miembros/cedulas', 'public');
                $data['anexo_cedula'] = $path;
            }

            if (isset($data['anexo_foto']) && $data['anexo_foto'] instanceof \Illuminate\Http\UploadedFile) {
                $path = $data['anexo_foto']->store('documentos/miembros/fotos', 'public');
                $data['anexo_foto'] = $path;
            }

            $data['id_user_registra'] = Auth::id();
            
            // Estado por defecto si no se especifica
            if (!isset($data['id_estado_miembro'])) {
                $data['id_estado_miembro'] = 1; 
            }
            
            // Tipo de miembro por defecto si no se especifica
            if (!isset($data['id_tipo_miembro'])) {
                $data['id_tipo_miembro'] = 1; 
            }

            $miembro = Miembro::create($data);
            
            DB::commit();
            return $miembro;
        } catch (Exception $e) {
            DB::rollBack();
            // Eliminar archivos si se subieron
            if (isset($data['anexo_cedula']) && Storage::disk('public')->exists($data['anexo_cedula'])) {
                Storage::disk('public')->delete($data['anexo_cedula']);
            }
            if (isset($data['anexo_foto']) && Storage::disk('public')->exists($data['anexo_foto'])) {
                Storage::disk('public')->delete($data['anexo_foto']);
            }
            throw $e;
        }
    }

    public function actualizar(Miembro $miembro, array $data)
    {
        DB::beginTransaction();
        try {
            // Mapear id_estado a id_estado_miembro si viene del request
            if (isset($data['id_estado']) && !isset($data['id_estado_miembro'])) {
                $data['id_estado_miembro'] = $data['id_estado'];
            }

            if (isset($data['anexo_cedula']) && $data['anexo_cedula'] instanceof \Illuminate\Http\UploadedFile) {
                // Eliminar anterior
                if ($miembro->anexo_cedula && Storage::disk('public')->exists($miembro->anexo_cedula)) {
                    Storage::disk('public')->delete($miembro->anexo_cedula);
                }
                $path = $data['anexo_cedula']->store('documentos/miembros/cedulas', 'public');
                $data['anexo_cedula'] = $path;
            }

            if (isset($data['anexo_foto']) && $data['anexo_foto'] instanceof \Illuminate\Http\UploadedFile) {
                // Eliminar anterior
                if ($miembro->anexo_foto && Storage::disk('public')->exists($miembro->anexo_foto)) {
                    Storage::disk('public')->delete($miembro->anexo_foto);
                }
                $path = $data['anexo_foto']->store('documentos/miembros/fotos', 'public');
                $data['anexo_foto'] = $path;
            }

            $miembro->update($data);
            
            DB::commit();
            return $miembro;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function eliminar(Miembro $miembro)
    {
        // Opcional: Soft delete o hard delete
        // Si es hard delete, borrar archivos
        if ($miembro->anexo_cedula && Storage::disk('public')->exists($miembro->anexo_cedula)) {
            Storage::disk('public')->delete($miembro->anexo_cedula);
        }
        if ($miembro->anexo_foto && Storage::disk('public')->exists($miembro->anexo_foto)) {
            Storage::disk('public')->delete($miembro->anexo_foto);
        }
        return $miembro->delete();
    }
}

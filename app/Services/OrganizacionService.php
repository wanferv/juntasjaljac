<?php

namespace App\Services;

use App\Models\Dignatario;
use App\Models\Cargo;
use App\Models\Periodo;
use App\Models\Junta;
use App\Models\Ciudadano;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class OrganizacionService
{
    /**
     * Registrar un nuevo dignatario
     */
    public function registrarDignatario($data)
    {
        DB::beginTransaction();
        
        try {
            // Validar que el cargo no esté ocupado
            $this->validarCargoDisponible(
                $data['id_junta'], 
                $data['id_cargo'], 
                $data['id_periodo']
            );
            
            // Validar que el ciudadano no tenga otro cargo activo en la misma junta
            $this->validarCiudadanoSinCargoActivo(
                $data['id_ciudadano'], 
                $data['id_junta'], 
                $data['id_periodo']
            );
            
            // Procesar archivo de nombramiento si existe
            if (isset($data['documento_nombramiento']) && $data['documento_nombramiento']) {
                $data['documento_nombramiento'] = $this->guardarDocumento(
                    $data['documento_nombramiento'],
                    $data['id_junta']
                );
            }
            
            // Crear dignatario
            $dignatario = Dignatario::create($data);
            
            DB::commit();
            
            return [
                'success' => true,
                'dignatario' => $dignatario->load(['cargo', 'ciudadano', 'periodo', 'junta'])
            ];
            
        } catch (Exception $e) {
            DB::rollBack();
            
            // Eliminar archivo si se subió
            if (isset($data['documento_nombramiento']) && Storage::exists($data['documento_nombramiento'])) {
                Storage::delete($data['documento_nombramiento']);
            }
            
            throw $e;
        }
    }
    
    /**
     * Actualizar dignatario
     */
    public function actualizarDignatario($id, $data)
    {
        DB::beginTransaction();
        
        try {
            $dignatario = Dignatario::findOrFail($id);
            
            // Si está cambiando de cargo, validar disponibilidad
            if (isset($data['id_cargo']) && $data['id_cargo'] != $dignatario->id_cargo) {
                $this->validarCargoDisponible(
                    $dignatario->id_junta, 
                    $data['id_cargo'], 
                    $dignatario->id_periodo,
                    $id // Excluir el registro actual
                );
            }
            
            // Procesar nuevo documento si existe
            if (isset($data['documento_nombramiento']) && $data['documento_nombramiento']) {
                // Eliminar documento anterior
                if ($dignatario->documento_nombramiento) {
                    Storage::delete($dignatario->documento_nombramiento);
                }
                
                $data['documento_nombramiento'] = $this->guardarDocumento(
                    $data['documento_nombramiento'],
                    $dignatario->id_junta
                );
            }
            
            $dignatario->update($data);
            
            DB::commit();
            
            return [
                'success' => true,
                'dignatario' => $dignatario->fresh()->load(['cargo', 'ciudadano', 'periodo', 'junta'])
            ];
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    /**
     * Finalizar cargo de dignatario (renuncia, destitución, etc.)
     */
    public function finalizarCargo($id, $fechaRetiro, $motivoRetiro, $observaciones = null)
    {
        DB::beginTransaction();
        
        try {
            $dignatario = Dignatario::findOrFail($id);
            
            $dignatario->update([
                'fecha_retiro' => $fechaRetiro,
                'motivo_retiro' => $motivoRetiro,
                'estado' => 'inactivo',
                'observaciones' => $observaciones
            ]);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Cargo finalizado correctamente'
            ];
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    /**
     * Cerrar periodo (finalizar todos los cargos activos)
     */
    public function cerrarPeriodo($idPeriodo, $fechaCierre)
    {
        DB::beginTransaction();
        
        try {
            $periodo = Periodo::findOrFail($idPeriodo);
            
            // Finalizar todos los dignatarios activos del periodo
            Dignatario::where('id_periodo', $idPeriodo)
                ->where('estado', 'activo')
                ->whereNull('fecha_retiro')
                ->update([
                    'fecha_retiro' => $fechaCierre,
                    'estado' => 'inactivo',
                    'motivo_retiro' => 'otro',
                    'observaciones' => 'Finalización automática por cierre de periodo'
                ]);
            
            // Cambiar estado del periodo
            $periodo->update(['estado' => 'cerrado']);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Periodo cerrado correctamente',
                'dignatarios_finalizados' => Dignatario::where('id_periodo', $idPeriodo)->count()
            ];
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    /**
     * Obtener estructura organizativa de una junta (organigrama)
     */
    public function obtenerOrganigrama($idJunta, $idPeriodo = null)
    {
        // Si no se especifica periodo, usar el activo
        if (!$idPeriodo) {
            $periodo = Periodo::activo()->first();
            $idPeriodo = $periodo ? $periodo->id : null;
        }
        
        if (!$idPeriodo) {
            return [
                'estructura' => [],
                'junta' => Junta::find($idJunta),
                'periodo' => null
            ];
        }
        
        // Obtener dignatarios vigentes ordenados por jerarquía
        $dignatarios = Dignatario::with(['cargo', 'ciudadano', 'comision'])
            ->where('id_junta', $idJunta)
            ->where('id_periodo', $idPeriodo)
            ->where('estado', 'activo')
            ->whereNull('fecha_retiro')
            ->whereHas('cargo', function($q) {
                $q->orderBy('nivel_jerarquico', 'asc');
            })
            ->get();
        
        // Agrupar por comisión
        $estructura = [
            'mesa_directiva' => [],
            'comisiones' => []
        ];
        
        // Cargos principales (nivel_jerarquico <= 5)
        $mesaDirectiva = $dignatarios->filter(function($d) {
            return $d->cargo->nivel_jerarquico <= 5;
        })->sortBy('cargo.nivel_jerarquico');
        
        foreach ($mesaDirectiva as $dignatario) {
            $estructura['mesa_directiva'][] = [
                'id' => $dignatario->id,
                'id_cargo' => $dignatario->id_cargo,
                'cargo' => $dignatario->cargo->nombre,
                'nivel' => $dignatario->cargo->nivel_jerarquico,
                'nivel_jerarquico' => $dignatario->cargo->nivel_jerarquico,
                'nombre_completo' => $dignatario->nombre_completo,
                'foto' => $dignatario->ciudadano->foto ?? null,
                'email' => $dignatario->ciudadano->email ?? null,
                'telefono' => $dignatario->ciudadano->telefono ?? null,
                'fecha_posesion' => $dignatario->fecha_posesion->format('Y-m-d'),
                'tiempo_cargo' => $dignatario->tiempo_en_cargo
            ];
        }
        
        // Comisiones
        $conComision = $dignatarios->filter(function($d) {
            return $d->id_comision !== null;
        })->groupBy('id_comision');
        
        foreach ($conComision as $idComision => $miembros) {
            $comision = $miembros->first()->comision;
            
            $estructura['comisiones'][] = [
                'id' => $comision->id,
                'nombre' => $comision->nombre,
                'icono' => $comision->icono,
                'color' => $comision->color,
                'miembros' => $miembros->map(function($d) {
                    return [
                        'id' => $d->id,
                        'cargo' => $d->cargo->nombre,
                        'nombre_completo' => $d->nombre_completo,
                        'foto' => $d->ciudadano->foto ?? null
                    ];
                })->toArray()
            ];
        }
        
        return [
            'estructura' => $estructura,
            'junta' => Junta::find($idJunta),
            'periodo' => Periodo::find($idPeriodo)
        ];
    }
    
    /**
     * Obtener historial de dignatarios de una junta
     */
    public function obtenerHistorial($idJunta, $filters = [])
    {
        $query = Dignatario::with(['cargo', 'ciudadano', 'periodo'])
            ->where('id_junta', $idJunta);
        
        if (isset($filters['id_periodo'])) {
            $query->where('id_periodo', $filters['id_periodo']);
        }
        
        if (isset($filters['id_cargo'])) {
            $query->where('id_cargo', $filters['id_cargo']);
        }
        
        if (isset($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }
        
        return $query->orderBy('fecha_posesion', 'desc')->paginate(15);
    }
    
    /**
     * Generar certificado de composición de junta
     */
    public function generarCertificado($idJunta, $idPeriodo)
    {
        $data = $this->obtenerOrganigrama($idJunta, $idPeriodo);
        
        // TODO: Generar PDF con DomPDF
        // Por ahora retornamos los datos
        return $data;
    }
    
    /**
     * Validar que un cargo esté disponible
     */
    private function validarCargoDisponible($idJunta, $idCargo, $idPeriodo, $excluirId = null)
    {
        $query = Dignatario::where('id_junta', $idJunta)
            ->where('id_cargo', $idCargo)
            ->where('id_periodo', $idPeriodo)
            ->where('estado', 'activo')
            ->whereNull('fecha_retiro');
        
        if ($excluirId) {
            $query->where('id', '!=', $excluirId);
        }
        
        if ($query->exists()) {
            $cargo = Cargo::find($idCargo);
            throw new Exception("El cargo de {$cargo->nombre} ya está ocupado en este periodo.");
        }
    }
    
    /**
     * Validar que un ciudadano no tenga otro cargo activo
     */
    private function validarCiudadanoSinCargoActivo($idCiudadano, $idJunta, $idPeriodo)
    {
        $cargoActivo = Dignatario::where('id_ciudadano', $idCiudadano)
            ->where('id_junta', $idJunta)
            ->where('id_periodo', $idPeriodo)
            ->where('estado', 'activo')
            ->whereNull('fecha_retiro')
            ->with('cargo')
            ->first();
        
        if ($cargoActivo) {
            throw new Exception("El ciudadano ya tiene el cargo de {$cargoActivo->cargo->nombre} activo en esta junta.");
        }
    }
    
    /**
     * Guardar documento de nombramiento
     */
    private function guardarDocumento($file, $idJunta)
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("dignatarios/junta_{$idJunta}", $filename, 'public');
        
        return $path;
    }
}

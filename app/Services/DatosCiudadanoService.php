<?php

namespace App\Services;

use App\Models\DatosCiudadano;
use App\Models\Ciudadano;
use App\Models\CategoriaDatoCiudadano;
use App\Models\TipoDatoCiudadano;
use App\Models\OpcionTipoDatoCiudadano;
use App\Models\OrigenDatoCiudadano;
use App\Models\EstadoDatoCiudadano;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\UploadedFile;

class DatosCiudadanoService
{
    /**
     * Obtener todos los datos de un ciudadano con relaciones
     */
    public function getDatosCiudadano($idCiudadano)
    {
        return DatosCiudadano::with([
            'categoria',
            'tipoDato.opciones',
            'opcionSeleccionada',
            'origen',
            'estado'
        ])
        ->where('id_ciudadano', $idCiudadano)
        ->orderBy('id_categoria_dato')
        ->orderBy('id_tipo_dato')
        ->get();
    }

    /**
     * Verificar si un ciudadano tiene datos registrados
     */
    public function tieneDatos($idCiudadano)
    {
        return DatosCiudadano::where('id_ciudadano', $idCiudadano)->exists();
    }

    /**
     * Obtener ciudadanos sin datos registrados
     */
    public function getCiudadanosSinDatos()
    {
        return Ciudadano::leftJoin('gup_dt_datos_ciudadanos', 'gup_ciudadanos.id', '=', 'gup_dt_datos_ciudadanos.id_ciudadano')
            ->whereNull('gup_dt_datos_ciudadanos.id')
            ->select('gup_ciudadanos.*')
            ->get();
    }

    /**
     * Crear un nuevo dato de ciudadano
     */
    public function crearDato(array $data)
    {
        // Validar datos
        $validator = Validator::make($data, [
            'id_ciudadano' => 'required|exists:gup_ciudadanos,id',
            'id_categoria_dato' => 'required|exists:gup_dt_categorias_datos_ciudadanos,id',
            'id_tipo_dato' => 'required|exists:gup_dt_tipos_datos_ciudadanos,id',
            'valor_opcion' => 'nullable|exists:gup_dt_opciones_tipos_datos_ciudadanos,id',
            'id_origen_dato' => 'required|exists:gup_dt_origenes_datos_ciudadanos,id',
            'file_evidencia' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'id_estado_dato' => 'required|exists:gup_dt_estado_datos_ciudadanos,id'
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        DB::beginTransaction();
        try {
            // Procesar archivo si existe
            $fileEvidencia = '';
            if (isset($data['file_evidencia']) && $data['file_evidencia'] instanceof UploadedFile) {
                $fileEvidencia = $this->guardarEvidencia($data['file_evidencia'], $data['id_ciudadano']);
            }

            $datoCiudadano = DatosCiudadano::create([
                'id_ciudadano' => $data['id_ciudadano'],
                'id_categoria_dato' => $data['id_categoria_dato'],
                'id_tipo_dato' => $data['id_tipo_dato'],
                'valor_opcion' => $data['valor_opcion'] ?? null,
                'id_origen_dato' => $data['id_origen_dato'],
                'file_evidencia' => $fileEvidencia,
                'id_estado_dato' => $data['id_estado_dato']
            ]);

            DB::commit();

            return [
                'success' => true,
                'data' => $datoCiudadano->load(['categoria', 'tipoDato', 'origen', 'estado', 'opcionSeleccionada']),
                'message' => 'Dato registrado exitosamente'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error al crear dato: ' . $e->getMessage()];
        }
    }

    /**
     * Actualizar un dato de ciudadano
     */
    public function actualizarDato($id, array $data)
    {
        $datoCiudadano = DatosCiudadano::find($id);
        
        if (!$datoCiudadano) {
            return ['success' => false, 'message' => 'Dato no encontrado'];
        }

        // Validar datos
        $validator = Validator::make($data, [
            'id_categoria_dato' => 'sometimes|exists:gup_dt_categorias_datos_ciudadanos,id',
            'id_tipo_dato' => 'sometimes|exists:gup_dt_tipos_datos_ciudadanos,id',
            'valor_opcion' => 'nullable|exists:gup_dt_opciones_tipos_datos_ciudadanos,id',
            'id_origen_dato' => 'sometimes|exists:gup_dt_origenes_datos_ciudadanos,id',
            'file_evidencia' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'id_estado_dato' => 'sometimes|exists:gup_dt_estado_datos_ciudadanos,id'
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        DB::beginTransaction();
        try {
            // Procesar archivo si existe
            if (isset($data['file_evidencia']) && $data['file_evidencia'] instanceof UploadedFile) {
                // Eliminar archivo anterior si existe
                if ($datoCiudadano->file_evidencia && Storage::exists($datoCiudadano->file_evidencia)) {
                    Storage::delete($datoCiudadano->file_evidencia);
                }
                $data['file_evidencia'] = $this->guardarEvidencia($data['file_evidencia'], $datoCiudadano->id_ciudadano);
            }

            $datoCiudadano->update($data);

            DB::commit();

            return [
                'success' => true,
                'data' => $datoCiudadano->fresh()->load(['categoria', 'tipoDato', 'origen', 'estado', 'opcionSeleccionada']),
                'message' => 'Dato actualizado exitosamente'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error al actualizar dato: ' . $e->getMessage()];
        }
    }

    /**
     * Eliminar un dato de ciudadano
     */
    public function eliminarDato($id)
    {
        $datoCiudadano = DatosCiudadano::find($id);
        
        if (!$datoCiudadano) {
            return ['success' => false, 'message' => 'Dato no encontrado'];
        }

        DB::beginTransaction();
        try {
            // Eliminar archivo si existe
            if ($datoCiudadano->file_evidencia && Storage::exists($datoCiudadano->file_evidencia)) {
                Storage::delete($datoCiudadano->file_evidencia);
            }

            $datoCiudadano->delete();

            DB::commit();

            return ['success' => true, 'message' => 'Dato eliminado exitosamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error al eliminar dato: ' . $e->getMessage()];
        }
    }

    /**
     * Guardar archivo de evidencia
     */
    private function guardarEvidencia(UploadedFile $file, $idCiudadano)
    {
        $filename = 'evidencia_' . $idCiudadano . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('evidencias_datos_ciudadanos', $filename, 'public');
        return $path;
    }

    /**
     * Obtener catálogos para formularios
     */
    public function getCatalogos()
    {
        return [
            'categorias' => CategoriaDatoCiudadano::all(),
            'tipos_datos' => TipoDatoCiudadano::with('opciones')->get(),
            'origenes' => OrigenDatoCiudadano::all(),
            'estados' => EstadoDatoCiudadano::all()
        ];
    }

    /**
     * Obtener opciones por tipo de dato
     */
    public function getOpcionesPorTipo($idTipoDato)
    {
        return OpcionTipoDatoCiudadano::where('id_tipo_dato_ciudadano', $idTipoDato)
            ->orderBy('ponderacion')
            ->get();
    }

    /**
     * Obtener tipos de datos filtrados por categoría
     */
    public function getTiposPorCategoria($idCategoria)
    {
        // Verificar si la columna id_categoria existe en la tabla
        if (Schema::hasColumn('gup_dt_tipos_datos_ciudadanos', 'id_categoria')) {
            // Si existe, filtrar por categoría
            return TipoDatoCiudadano::with('opciones')
                ->where('id_categoria', $idCategoria)
                ->orderBy('name')
                ->get();
        } else {
            // Si no existe, retornar todos los tipos (sin filtrar)
            // Esto permite que la funcionalidad siga trabajando hasta ejecutar la migración
            return TipoDatoCiudadano::with('opciones')
                ->orderBy('name')
                ->get();
        }
    }

    /**
     * Registrar datos masivos para un ciudadano
     */
    public function registrarDatosMasivos($idCiudadano, array $datos, $idOrigen = 1)
    {
        DB::beginTransaction();
        try {
            $resultados = [];
            
            foreach ($datos as $dato) {
                $resultado = $this->crearDato([
                    'id_ciudadano' => $idCiudadano,
                    'id_categoria_dato' => $dato['id_categoria_dato'],
                    'id_tipo_dato' => $dato['id_tipo_dato'],
                    'id_origen_dato' => $idOrigen,
                    'file_evidencia' => $dato['file_evidencia'] ?? '',
                    'id_estado_dato' => $dato['id_estado_dato'] ?? 2 // Sin validar por defecto
                ]);
                
                $resultados[] = $resultado;
            }

            DB::commit();

            return [
                'success' => true,
                'data' => $resultados,
                'message' => 'Datos registrados exitosamente'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error al registrar datos masivos: ' . $e->getMessage()];
        }
    }
}

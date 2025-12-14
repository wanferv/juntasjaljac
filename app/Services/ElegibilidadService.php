<?php

namespace App\Services;

use App\Models\{Ciudadano, PostulacionOferta, OfertaRequerimiento, PostulacionRequerimiento};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ElegibilidadService
{
    /**
     * Validadores automáticos mapeados por nombre de tipo de requerimiento
     */
    private const VALIDADORES_AUTOMATICOS = [
        'Edad' => 'validarEdad',
        'Género' => 'validarGenero',
        'Ciudad de Residencia' => 'validarCiudad',
        'Estrato Socioeconómico' => 'validarEstrato',
        'Discapacidad' => 'validarDiscapacidad',
        'Nivel Educativo' => 'validarNivelEducativo',
    ];

    /**
     * Valida automáticamente todos los requerimientos de una postulación
     * 
     * @param int $idPostulacion
     * @return array Resultado de la validación con estadísticas
     */
    public function validarRequerimientosAutomaticos(int $idPostulacion): array
    {
        try {
            DB::beginTransaction();

            $postulacion = PostulacionOferta::with([
                'ciudadano', 
                'oferta.requerimientos.tipoRequerimiento'
            ])->findOrFail($idPostulacion);

            $ciudadano = $postulacion->ciudadano;
            $requerimientosOferta = $postulacion->oferta->requerimientos;

            $resultados = [
                'total' => 0,
                'automaticos' => 0,
                'manuales' => 0,
                'aprobados' => 0,
                'rechazados' => 0,
                'pendientes' => 0,
                'detalles' => []
            ];

            foreach ($requerimientosOferta as $requerimiento) {
                $resultados['total']++;
                
                $tipoRequerimiento = $requerimiento->tipoRequerimiento;
                
                // Verificar si el requerimiento es automatizable
                if ($tipoRequerimiento && $tipoRequerimiento->es_automatizable) {
                    $resultados['automaticos']++;
                    
                    // Validar usando el nuevo sistema basado en campo_validar
                    $resultado = $this->validarRequerimientoAutomatico($ciudadano, $tipoRequerimiento);
                    
                    // Crear o actualizar registro en postulacion_requerimientos
                    $postulacionReq = PostulacionRequerimiento::updateOrCreate(
                        [
                            'id_postulacion' => $idPostulacion,
                            'id_requerimiento' => $requerimiento->id
                        ],
                        [
                            'cumple' => $resultado['cumple'] ? 1 : 0,
                            'observaciones' => $resultado['mensaje'],
                            'fecha_verificacion' => now(),
                            'verificado_por' => null, // Sistema automático
                            'motivo_rechazo' => $resultado['cumple'] ? null : $resultado['motivo_rechazo']
                        ]
                    );

                    if ($resultado['cumple']) {
                        $resultados['aprobados']++;
                    } else {
                        $resultados['rechazados']++;
                    }

                    $resultados['detalles'][] = array_merge($resultado, [
                        'tipo' => $tipoRequerimiento->name,
                        'id_postulacion_req' => $postulacionReq->id
                    ]);
                } else {
                    // Requerimiento manual (requiere archivo o revisión humana)
                    $resultados['manuales']++;
                    
                    // Verificar si ya existe el registro
                    $existente = PostulacionRequerimiento::where('id_postulacion', $idPostulacion)
                        ->where('id_requerimiento', $requerimiento->id)
                        ->first();
                    
                    if (!$existente) {
                        PostulacionRequerimiento::create([
                            'id_postulacion' => $idPostulacion,
                            'id_requerimiento' => $requerimiento->id,
                            'cumple' => null, // Pendiente de revisión manual
                            'observaciones' => 'Pendiente de verificación manual',
                        ]);
                        $resultados['pendientes']++;
                    } else {
                        // Si ya existe, contar según su estado
                        if ($existente->cumple === null) {
                            $resultados['pendientes']++;
                        } elseif ($existente->cumple == 1) {
                            $resultados['aprobados']++;
                        } else {
                            $resultados['rechazados']++;
                        }
                    }

                    $resultados['detalles'][] = [
                        'tipo' => $tipoRequerimiento ? $tipoRequerimiento->name : 'Sin tipo',
                        'automatico' => false,
                        'cumple' => $existente ? $existente->cumple : null,
                        'mensaje' => 'Requiere validación manual'
                    ];
                }
            }

            DB::commit();

            return [
                'success' => true,
                'postulacion_id' => $idPostulacion,
                'ciudadano' => [
                    'id' => $ciudadano->id,
                    'nombre_completo' => trim("{$ciudadano->{'1er_nombre'}} {$ciudadano->{'2do_nombre'}} {$ciudadano->{'1er_apellido'}} {$ciudadano->{'2do_apellido'}}"),
                ],
                'estadisticas' => $resultados,
                'es_elegible' => $resultados['rechazados'] === 0,
                'requiere_revision_manual' => $resultados['manuales'] > 0,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en validación automática de requerimientos', [
                'postulacion_id' => $idPostulacion,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Error al validar requerimientos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Valida un requerimiento automático basado en el campo_validar
     */
    private function validarRequerimientoAutomatico($ciudadano, $tipoRequerimiento): array
    {
        $campoValidar = $tipoRequerimiento->campo_validar;
        $operador = $tipoRequerimiento->operador_validacion;
        
        // Llamar al método específico según el campo
        switch ($campoValidar) {
            case 'edad':
                return $this->validarEdadNuevo($ciudadano, $tipoRequerimiento);
            case 'genero':
                return $this->validarGeneroNuevo($ciudadano, $tipoRequerimiento);
            case 'ciudad':
                return $this->validarCiudadNuevo($ciudadano, $tipoRequerimiento);
            case 'estrato':
                return $this->validarEstratoNuevo($ciudadano, $tipoRequerimiento);
            case 'discapacidad':
                return $this->validarDiscapacidadNuevo($ciudadano, $tipoRequerimiento);
            case 'nivel_educativo':
                return $this->validarNivelEducativoNuevo($ciudadano, $tipoRequerimiento);
            default:
                return [
                    'automatico' => true,
                    'cumple' => false,
                    'mensaje' => "Campo de validación '{$campoValidar}' no soportado",
                    'motivo_rechazo' => 'Sistema de validación no configurado correctamente'
                ];
        }
    }

    /**
     * Nueva validación de edad usando campo_validar
     */
    private function validarEdadNuevo($ciudadano, $tipoRequerimiento): array
    {
        if (!$ciudadano->fecha_nacimiento) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'Fecha de nacimiento no registrada',
                'motivo_rechazo' => 'No se puede validar la edad sin fecha de nacimiento'
            ];
        }

        $edad = Carbon::parse($ciudadano->fecha_nacimiento)->age;
        $operador = $tipoRequerimiento->operador_validacion;
        
        $cumple = false;
        $mensaje = '';
        
        switch ($operador) {
            case 'BETWEEN':
                $min = (int) $tipoRequerimiento->valor_minimo;
                $max = (int) $tipoRequerimiento->valor_maximo;
                $cumple = $edad >= $min && $edad <= $max;
                $mensaje = $cumple 
                    ? "Edad válida: {$edad} años (rango permitido: {$min}-{$max})"
                    : "Edad fuera de rango: {$edad} años (rango requerido: {$min}-{$max})";
                break;
                
            case '>=':
                $valor = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $edad >= $valor;
                $mensaje = $cumple
                    ? "Edad válida: {$edad} años (mínimo: {$valor})"
                    : "Edad insuficiente: {$edad} años (mínimo requerido: {$valor})";
                break;
                
            case '<=':
                $valor = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $edad <= $valor;
                $mensaje = $cumple
                    ? "Edad válida: {$edad} años (máximo: {$valor})"
                    : "Edad excede el máximo: {$edad} años (máximo permitido: {$valor})";
                break;
                
            case '=':
                $valor = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $edad == $valor;
                $mensaje = $cumple
                    ? "Edad válida: {$edad} años"
                    : "Edad no coincide: {$edad} años (requerido: {$valor})";
                break;
        }

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $mensaje,
            'motivo_rechazo' => $cumple ? null : $mensaje,
            'valor_ciudadano' => $edad,
            'operador' => $operador
        ];
    }

    /**
     * Validación de género usando campo_validar
     */
    private function validarGeneroNuevo($ciudadano, $tipoRequerimiento): array
    {
        if (!$ciudadano->id_genero) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'Género no registrado',
                'motivo_rechazo' => 'No se puede validar sin información de género'
            ];
        }

        $generoPermitidos = json_decode($tipoRequerimiento->valor_esperado, true) ?? [];
        $cumple = in_array($ciudadano->id_genero, $generoPermitidos);

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Género válido" 
                : "Género no cumple con los requisitos del programa",
            'motivo_rechazo' => $cumple ? null : "El género del ciudadano no está permitido para esta oferta",
            'valor_ciudadano' => $ciudadano->id_genero
        ];
    }

    /**
     * Validación de ciudad usando campo_validar
     */
    private function validarCiudadNuevo($ciudadano, $tipoRequerimiento): array
    {
        if (!$ciudadano->id_ciudad) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'Ciudad de residencia no registrada',
                'motivo_rechazo' => 'No se puede validar sin información de ciudad'
            ];
        }

        $ciudadesPermitidas = json_decode($tipoRequerimiento->valor_esperado, true) ?? [];
        $cumple = in_array($ciudadano->id_ciudad, $ciudadesPermitidas);

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Ciudad de residencia válida" 
                : "Ciudad de residencia no cumple con los requisitos",
            'motivo_rechazo' => $cumple ? null : "La ciudad de residencia no está permitida para esta oferta",
            'valor_ciudadano' => $ciudadano->id_ciudad
        ];
    }

    /**
     * Validación de estrato usando campo_validar
     */
    private function validarEstratoNuevo($ciudadano, $tipoRequerimiento): array
    {
        if (!$ciudadano->estrato) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'Estrato socioeconómico no registrado',
                'motivo_rechazo' => 'No se puede validar sin información de estrato'
            ];
        }

        $operador = $tipoRequerimiento->operador_validacion;
        $cumple = false;
        $mensaje = '';
        
        switch ($operador) {
            case 'IN':
                $estratosPermitidos = json_decode($tipoRequerimiento->valor_esperado, true) ?? [];
                $cumple = in_array($ciudadano->estrato, $estratosPermitidos);
                $mensaje = $cumple 
                    ? "Estrato válido: {$ciudadano->estrato}" 
                    : "Estrato {$ciudadano->estrato} no permitido";
                break;
                
            case 'BETWEEN':
                $min = (int) $tipoRequerimiento->valor_minimo;
                $max = (int) $tipoRequerimiento->valor_maximo;
                $cumple = $ciudadano->estrato >= $min && $ciudadano->estrato <= $max;
                $mensaje = $cumple
                    ? "Estrato válido: {$ciudadano->estrato}"
                    : "Estrato {$ciudadano->estrato} fuera de rango ({$min}-{$max})";
                break;
                
            case '=':
                $valor = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $ciudadano->estrato == $valor;
                $mensaje = $cumple
                    ? "Estrato válido: {$ciudadano->estrato}"
                    : "Estrato {$ciudadano->estrato} no coincide (requerido: {$valor})";
                break;
        }

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $mensaje,
            'motivo_rechazo' => $cumple ? null : $mensaje,
            'valor_ciudadano' => $ciudadano->estrato
        ];
    }

    /**
     * Validación de discapacidad usando campo_validar
     */
    private function validarDiscapacidadNuevo($ciudadano, $tipoRequerimiento): array
    {
        $tieneDiscapacidad = (bool) $ciudadano->discapacidad;
        $requiereDiscapacidad = $tipoRequerimiento->valor_esperado === 'true' || 
                                $tipoRequerimiento->valor_esperado === '1' ||
                                $tipoRequerimiento->valor_esperado === 1;
        
        $cumple = $tieneDiscapacidad === $requiereDiscapacidad;

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? ($tieneDiscapacidad ? "Tiene discapacidad registrada" : "No requiere discapacidad")
                : ($requiereDiscapacidad ? "Requiere tener discapacidad registrada" : "No debe tener discapacidad registrada"),
            'motivo_rechazo' => $cumple ? null : "No cumple con el requisito de discapacidad",
            'valor_ciudadano' => $tieneDiscapacidad
        ];
    }

    /**
     * Validación de nivel educativo usando campo_validar
     */
    private function validarNivelEducativoNuevo($ciudadano, $tipoRequerimiento): array
    {
        if (!$ciudadano->id_nivel_educativo) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'Nivel educativo no registrado',
                'motivo_rechazo' => 'No se puede validar sin información de nivel educativo'
            ];
        }

        $operador = $tipoRequerimiento->operador_validacion;
        $cumple = false;
        $mensaje = '';
        
        switch ($operador) {
            case '>=':
                $nivelMinimo = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $ciudadano->id_nivel_educativo >= $nivelMinimo;
                $mensaje = $cumple
                    ? "Nivel educativo suficiente"
                    : "Nivel educativo insuficiente (requerido mínimo: {$nivelMinimo})";
                break;
                
            case '<=':
                $nivelMaximo = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $ciudadano->id_nivel_educativo <= $nivelMaximo;
                $mensaje = $cumple
                    ? "Nivel educativo válido"
                    : "Nivel educativo excede el máximo permitido";
                break;
                
            case '=':
                $nivelRequerido = (int) $tipoRequerimiento->valor_esperado;
                $cumple = $ciudadano->id_nivel_educativo == $nivelRequerido;
                $mensaje = $cumple
                    ? "Nivel educativo válido"
                    : "Nivel educativo no coincide con el requerido";
                break;
        }

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $mensaje,
            'motivo_rechazo' => $cumple ? null : $mensaje,
            'valor_ciudadano' => $ciudadano->id_nivel_educativo
        ];
    }

    /**
     * Validación de edad LEGACY (mantener por compatibilidad)
     */
    private function validarEdad(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        if (!$ciudadano->fecha_nacimiento) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'El ciudadano no tiene fecha de nacimiento registrada',
                'motivo_rechazo' => 'Fecha de nacimiento no disponible',
                'valor_ciudadano' => null,
                'valor_esperado' => $requerimiento->valor_minimo . ' - ' . $requerimiento->valor_maximo
            ];
        }

        $edad = Carbon::parse($ciudadano->fecha_nacimiento)->age;
        $edadMin = (int)$requerimiento->valor_minimo;
        $edadMax = (int)$requerimiento->valor_maximo;

        $cumple = $edad >= $edadMin && $edad <= $edadMax;

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Cumple con el rango de edad ({$edad} años)" 
                : "No cumple con el rango de edad requerido ({$edadMin}-{$edadMax} años)",
            'motivo_rechazo' => $cumple ? null : "Edad actual: {$edad} años. Rango requerido: {$edadMin}-{$edadMax}",
            'valor_ciudadano' => $edad,
            'valor_esperado' => "{$edadMin} - {$edadMax} años"
        ];
    }

    /**
     * Valida requerimiento de género
     */
    private function validarGenero(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        $generosPermitidos = json_decode($requerimiento->valor_esperado, true) ?? [];
        $generoId = $ciudadano->genero_id;

        if (!$generoId) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'El ciudadano no tiene género registrado',
                'motivo_rechazo' => 'Género no disponible en el perfil',
                'valor_ciudadano' => null,
                'valor_esperado' => 'IDs: ' . implode(', ', $generosPermitidos)
            ];
        }

        $cumple = in_array($generoId, $generosPermitidos);

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Cumple con el género requerido ({$ciudadano->genero->nombre})" 
                : "No cumple con el género requerido",
            'motivo_rechazo' => $cumple ? null : "Género actual: {$ciudadano->genero->nombre}. Géneros permitidos: " . $this->obtenerNombresGeneros($generosPermitidos),
            'valor_ciudadano' => $ciudadano->genero->nombre ?? 'N/A',
            'valor_esperado' => $this->obtenerNombresGeneros($generosPermitidos)
        ];
    }

    /**
     * Valida requerimiento de ciudad
     */
    private function validarCiudad(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        $ciudadesPermitidas = json_decode($requerimiento->valor_esperado, true) ?? [];
        $ciudadId = $ciudadano->id_ciudad;

        if (!$ciudadId) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'El ciudadano no tiene ciudad registrada',
                'motivo_rechazo' => 'Ciudad de residencia no disponible',
                'valor_ciudadano' => null,
                'valor_esperado' => 'IDs: ' . implode(', ', $ciudadesPermitidas)
            ];
        }

        $cumple = in_array($ciudadId, $ciudadesPermitidas);

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Reside en ciudad permitida ({$ciudadano->ciudad->nombre})" 
                : "No reside en las ciudades permitidas para esta oferta",
            'motivo_rechazo' => $cumple ? null : "Ciudad actual: {$ciudadano->ciudad->nombre}",
            'valor_ciudadano' => $ciudadano->ciudad->nombre ?? 'N/A',
            'valor_esperado' => $this->obtenerNombresCiudades($ciudadesPermitidas)
        ];
    }

    /**
     * Valida requerimiento de estrato
     */
    private function validarEstrato(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        $estrato = $ciudadano->estrato;

        if ($estrato === null) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'El ciudadano no tiene estrato registrado',
                'motivo_rechazo' => 'Estrato socioeconómico no disponible',
                'valor_ciudadano' => null,
                'valor_esperado' => $requerimiento->valor_minimo . ' - ' . $requerimiento->valor_maximo
            ];
        }

        $estratoMin = (int)$requerimiento->valor_minimo;
        $estratoMax = (int)$requerimiento->valor_maximo;

        $cumple = $estrato >= $estratoMin && $estrato <= $estratoMax;

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Cumple con el estrato requerido (Estrato {$estrato})" 
                : "No cumple con el rango de estrato requerido",
            'motivo_rechazo' => $cumple ? null : "Estrato actual: {$estrato}. Rango requerido: {$estratoMin}-{$estratoMax}",
            'valor_ciudadano' => $estrato,
            'valor_esperado' => "Estrato {$estratoMin} - {$estratoMax}"
        ];
    }

    /**
     * Valida requerimiento de discapacidad
     */
    private function validarDiscapacidad(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        $requiereDiscapacidad = filter_var($requerimiento->valor_esperado, FILTER_VALIDATE_BOOLEAN);
        $tieneDiscapacidad = $ciudadano->discapacidad_id > 0;

        $cumple = $requiereDiscapacidad === $tieneDiscapacidad;

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? ($tieneDiscapacidad ? "Tiene discapacidad registrada" : "No requiere tener discapacidad")
                : ($requiereDiscapacidad ? "Requiere tener discapacidad registrada" : "No debe tener discapacidad"),
            'motivo_rechazo' => $cumple ? null : ($requiereDiscapacidad ? "El ciudadano no tiene discapacidad registrada" : "El ciudadano tiene discapacidad y esta oferta no lo permite"),
            'valor_ciudadano' => $tieneDiscapacidad ? ($ciudadano->discapacidad->name ?? 'Sí') : 'No',
            'valor_esperado' => $requiereDiscapacidad ? 'Debe tener discapacidad' : 'No debe tener discapacidad'
        ];
    }

    /**
     * Valida requerimiento de nivel educativo
     */
    private function validarNivelEducativo(Ciudadano $ciudadano, OfertaRequerimiento $requerimiento): array
    {
        $nivelMinimo = (int)$requerimiento->valor_minimo;
        $nivelActual = $ciudadano->nivel_educativo_id;

        if (!$nivelActual) {
            return [
                'automatico' => true,
                'cumple' => false,
                'mensaje' => 'El ciudadano no tiene nivel educativo registrado',
                'motivo_rechazo' => 'Nivel educativo no disponible',
                'valor_ciudadano' => null,
                'valor_esperado' => "ID mínimo: {$nivelMinimo}"
            ];
        }

        $cumple = $nivelActual >= $nivelMinimo;

        return [
            'automatico' => true,
            'cumple' => $cumple,
            'mensaje' => $cumple 
                ? "Cumple con el nivel educativo mínimo ({$ciudadano->nivelEducativo->name})" 
                : "No cumple con el nivel educativo mínimo requerido",
            'motivo_rechazo' => $cumple ? null : "Nivel actual: {$ciudadano->nivelEducativo->name}",
            'valor_ciudadano' => $ciudadano->nivelEducativo->name ?? 'N/A',
            'valor_esperado' => "Mínimo: ID {$nivelMinimo}"
        ];
    }

    // Métodos auxiliares
    private function obtenerNombresGeneros(array $ids): string
    {
        $generos = DB::table('gen_generos')->whereIn('id', $ids)->pluck('nombre')->toArray();
        return implode(', ', $generos);
    }

    private function obtenerNombresCiudades(array $ids): string
    {
        $ciudades = DB::table('gen_ciudades')->whereIn('id_ciudad', $ids)->pluck('nombre_ciudad')->toArray();
        return implode(', ', $ciudades);
    }

    /**
     * Obtiene el estado de cumplimiento de requerimientos de una postulación
     */
    public function obtenerEstadoRequerimientos(int $idPostulacion): array
    {
        $postulacion = PostulacionOferta::with([
            'requerimientos.ofertaRequerimiento.tipoRequerimiento',
            'requerimientos' => fn($q) => $q->orderBy('created_at', 'desc')
        ])->findOrFail($idPostulacion);

        $requerimientos = $postulacion->requerimientos->map(function ($req) {
            return [
                'id' => $req->id,
                'tipo' => $req->ofertaRequerimiento->tipoRequerimiento->name ?? 'N/A',
                'obligatorio' => (bool)$req->ofertaRequerimiento->obligatorio,
                'cumple' => $req->cumple,
                'estado' => $req->cumple === null ? 'Pendiente' : ($req->cumple ? 'Aprobado' : 'Rechazado'),
                'observaciones' => $req->observaciones,
                'motivo_rechazo' => $req->motivo_rechazo,
                'archivo_adjunto' => $req->archivo_adjunto,
                'verificado_por' => $req->verificado_por,
                'fecha_verificacion' => $req->fecha_verificacion,
            ];
        });

        return [
            'postulacion_id' => $idPostulacion,
            'total_requerimientos' => $requerimientos->count(),
            'aprobados' => $requerimientos->where('cumple', 1)->count(),
            'rechazados' => $requerimientos->where('cumple', 0)->count(),
            'pendientes' => $requerimientos->where('cumple', null)->count(),
            'cumple_todos_obligatorios' => $requerimientos
                ->where('obligatorio', true)
                ->where('cumple', '!==', 0)
                ->count() === $requerimientos->where('obligatorio', true)->count(),
            'requerimientos' => $requerimientos->values()
        ];
    }
}

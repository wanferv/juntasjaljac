<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CiudadanoRequest;
use App\Services\CiudadanoService;
use App\Services\Validation\RenecValidationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class CiudadanoController extends Controller
{
    protected CiudadanoService $ciudadanoService;
    protected RenecValidationService $renecValidationService;

    public function __construct(
        CiudadanoService $ciudadanoService,
        RenecValidationService $renecValidationService
    ) {
        $this->ciudadanoService = $ciudadanoService;
        $this->renecValidationService = $renecValidationService;
    }

    /**
     * Helper para respuesta exitosa uniforme
     */
    protected function ok(string $message, $data = null, int $code = 200): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
        ];
        if (!is_null($data)) {
            $payload['data'] = $data;
        }
        return response()->json($payload, $code);
    }

    /**
     * Helper para respuesta de error uniforme
     */
    protected function fail(string $message, int $code = 400, $error = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];
        if ($error) {
            $payload['error'] = config('app.debug') ? $error : 'internal_error';
        }
        return response()->json($payload, $code);
    }

    /**
     * Buscar ciudadano por tipo y número de identificación
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function buscarPorIdentificacion(Request $request): JsonResponse
    {
        try {
            $tipoIdentificacionId = $request->get('id_tipo_identificacion');
            $numeroIdentificacion = $request->get('numero_identificacion');
            
            if (!$tipoIdentificacionId) {
                return $this->fail('Debe seleccionar un tipo de identificación', 400);
            }
            
            if (!$numeroIdentificacion) {
                return $this->fail('Debe proporcionar un número de identificación', 400);
            }

            $ciudadano = $this->ciudadanoService->findByTipoYNumeroIdentificacion(
                $tipoIdentificacionId, 
                $numeroIdentificacion
            );
            
            if (!$ciudadano) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ciudadano no encontrado con ese tipo y número de identificación',
                    'data' => null
                ], 404);
            }

            // Formatear nombre completo
            $nombreCompleto = trim(
                ($ciudadano['1er_nombre'] ?? '') . ' ' .
                ($ciudadano['2do_nombre'] ?? '') . ' ' .
                ($ciudadano['1er_apellido'] ?? '') . ' ' .
                ($ciudadano['2do_apellido'] ?? '')
            );

            return $this->ok('Ciudadano encontrado', [
                'id' => $ciudadano->id,
                'nombre_completo' => $nombreCompleto,
                'numero_identificacion' => $ciudadano->numero_identificacion,
                'tipo_identificacion_id' => $ciudadano->tipo_identificacion_id,
                'tipo_identificacion' => $ciudadano->tipoIdentificacion->nombre ?? 'N/A'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al buscar ciudadano por identificación: ' . $e->getMessage());
            return $this->fail('Error al buscar el ciudadano', 500, $e->getMessage());
        }
    }

    /**
     * Listar todos los ciudadanos con paginación
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            
            // Aceptar todos los filtros disponibles
            $filters = $request->only([
                'search',
                'estado',
                'tipo_identificacion_id',
                'identificacion',
                'genero_id',
                'id_estado_civil',
                'pais_id',
                'departamento_id',
                'ciudad_id',
                'barrio_id',
                'id_zona',
                'id_comuna',
                'id_grupo_etnico',
                'id_nivel_educativo',
                'id_situacion_laboral',
                'id_nivel_ingresos',
                'estrato',
                'discapacidad_id',
                'id_regimen_salud',
                'id_pension'
            ]);

            $ciudadanos = $this->ciudadanoService->getAllPaginated($perPage, $filters);
            return $this->ok('Ciudadanos obtenidos correctamente', $ciudadanos);

        } catch (\Exception $e) {
            return $this->fail('Error al obtener los ciudadanos', 500, $e->getMessage());
        }
    }

    /**
     * Crear un nuevo ciudadano
     *
     * @param CiudadanoRequest $request
     * @return JsonResponse
     */
    public function store(CiudadanoRequest $request): JsonResponse
    {
        try {
            $ciudadano = $this->ciudadanoService->create($request->validated());

            // Validar automáticamente con RENEC
            try {
                $this->renecValidationService->validateCiudadano($ciudadano);
                // Recargar para obtener los campos actualizados
                $ciudadano->refresh();
            } catch (\Exception $e) {
                Log::error('Error en validación automática RENEC al crear: ' . $e->getMessage());
                // No fallamos la creación si falla la validación, solo logueamos
            }

            return $this->ok('Ciudadano creado exitosamente', $ciudadano, 201);

        } catch (\Exception $e) {
            // Detectar violación de integridad para devolver formato de validación
            $msg = $e->getMessage();
            if (str_contains($msg, 'Integrity constraint violation')) {
                // Intentar detectar la columna
                $campo = null;
                if (preg_match("/Column '([^']+)' cannot be null/i", $msg, $m)) {
                    $campo = $m[1];
                }
                $errors = [];
                if ($campo) {
                    // Mapear columnas DB a nombres de request
                    $map = [
                        'ocupacion_id' => 'ocupacion_id',
                        'numero_identificacion' => 'identificacion',
                        '1er_nombre' => 'nombre1',
                        '1er_apellido' => 'apellido1'
                    ];
                    $key = $map[$campo] ?? $campo;
                    $errors[$key] = ["El campo {$key} no puede ser nulo."];
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $errors ?: ['general'=>['Error de integridad de datos']]
                ], 422);
            }
            // Error general 1364 campo sin valor por defecto
            if (str_contains($msg, "Field 'numero_contacto' doesn't have a default value")) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => ['telefono' => ['El teléfono es obligatorio.']]
                ], 422);
            }
            return $this->fail('Error al crear el ciudadano', 400, $e->getMessage());
        }
    }

    /**
     * Mostrar un ciudadano específico
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $ciudadano = $this->ciudadanoService->getById($id);

            if (!$ciudadano) {
                return $this->fail('Ciudadano no encontrado', 404);
            }
            return $this->ok('Ciudadano obtenido correctamente', $ciudadano);

        } catch (\Exception $e) {
            return $this->fail('Error al obtener el ciudadano', 500, $e->getMessage());
        }
    }

    /**
     * Actualizar un ciudadano
     *
     * @param CiudadanoRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(CiudadanoRequest $request, int $id): JsonResponse
    {
           //Log::info('Datos del request update:', $request->all());
        try {
            $ciudadano = $this->ciudadanoService->update($id, $request->validated());

            // Validar automáticamente con RENEC al actualizar
            try {
                $this->renecValidationService->validateCiudadano($ciudadano);
                // Recargar para obtener los campos actualizados
                $ciudadano->refresh();
            } catch (\Exception $e) {
                Log::error('Error en validación automática RENEC al actualizar: ' . $e->getMessage());
            }

            return $this->ok('Ciudadano actualizado exitosamente', $ciudadano);

        } catch (\Exception $e) {
            $msg = $e->getMessage();
            if (str_contains($msg, 'Integrity constraint violation')) {
                $campo = null;
                if (preg_match("/Column '([^']+)' cannot be null/i", $msg, $m)) {
                    $campo = $m[1];
                }
                $errors = [];
                if ($campo) {
                    $map = [
                        'ocupacion_id' => 'ocupacion_id',
                        'numero_identificacion' => 'identificacion',
                        '1er_nombre' => 'nombre1',
                        '1er_apellido' => 'apellido1'
                    ];
                    $key = $map[$campo] ?? $campo;
                    $errors[$key] = ["El campo {$key} no puede ser nulo."];
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $errors ?: ['general'=>['Error de integridad de datos']]
                ], 422);
            }
            if (str_contains($msg, "Field 'numero_contacto' doesn't have a default value")) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => ['telefono' => ['El teléfono es obligatorio.']]
                ], 422);
            }
            return $this->fail('Error al actualizar el ciudadano', 400, $e->getMessage());
        }
    }

    /**
     * Eliminar un ciudadano (marcar como inactivo)
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->ciudadanoService->delete($id);
            return $this->ok('Ciudadano eliminado exitosamente');

        } catch (\Exception $e) {
            return $this->fail('Error al eliminar el ciudadano', 400, $e->getMessage());
        }
    }

    /**
     * Activar un ciudadano
     *
     * @param int $id
     * @return JsonResponse
     */
    public function activate(int $id): JsonResponse
    {
        try {
            $ciudadano = $this->ciudadanoService->activate($id);
            return $this->ok('Ciudadano activado exitosamente', $ciudadano);

        } catch (\Exception $e) {
            return $this->fail('Error al activar el ciudadano', 400, $e->getMessage());
        }
    }

    /**
     * Buscar ciudadanos por identificación
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchByIdentificacion(Request $request): JsonResponse
    {
        try {
            $identificacion = $request->get('identificacion');
            
            if (!$identificacion) {
                return $this->fail('Debe proporcionar un número de identificación', 400);
            }

            $ciudadanos = $this->ciudadanoService->searchByIdentificacion($identificacion);
            return $this->ok('Búsqueda completada', $ciudadanos);

        } catch (\Exception $e) {
            return $this->fail('Error en la búsqueda', 500, $e->getMessage());
        }
    }

    /**
     * Verificar si existe un ciudadano con la identificación dada
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkExists(Request $request): JsonResponse
    {
        try {
            $identificacion = $request->get('identificacion');
            
            if (!$identificacion) {
                return $this->fail('Debe proporcionar un número de identificación', 400);
            }

            $exists = $this->ciudadanoService->existsByIdentificacion($identificacion);
            
            if ($exists) {
                // Obtener los datos del ciudadano existente
                $ciudadanos = $this->ciudadanoService->searchByIdentificacion($identificacion);
                $ciudadano = $ciudadanos->first();
                
                return response()->json([
                    'success' => true,
                    'exists' => true,
                    'message' => 'Ya existe un ciudadano registrado con esta identificación',
                    'data' => $ciudadano
                ]);
            }
            
            return response()->json([
                'success' => true,
                'exists' => false,
                'message' => 'No existe un ciudadano con esta identificación'
            ]);

        } catch (\Exception $e) {
            return $this->fail('Error al verificar la identificación', 500, $e->getMessage());
        }
    }


    /**
     * Buscar ciudadanos por ubicación geográfica
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchByLocation(Request $request): JsonResponse
    {
        try {
            $lat = $request->get('lat');
            $lng = $request->get('lng');
            $radio = $request->get('radio', 5); // 5km por defecto

            if (!$lat || !$lng) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe proporcionar latitud y longitud'
                ], 400);
            }

            $ciudadanos = $this->ciudadanoService->getByLocation($lat, $lng, $radio);

            return response()->json([
                'success' => true,
                'message' => 'Búsqueda por ubicación completada',
                'data' => $ciudadanos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la búsqueda por ubicación',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar ciudadanos por query (para agregar a hogar)
     */
    public function buscar(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        try {
            $ciudadanos = $this->ciudadanoService->buscarCiudadanos($request->q);

            return response()->json([
                'success' => true,
                'data' => $ciudadanos,
                'message' => 'Búsqueda realizada exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error buscando ciudadanos', [
                'query' => $request->q,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error en la búsqueda',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener ciudadanos que no pertenecen a ningún hogar
     */
    public function sinHogar(Request $request): JsonResponse
    {
        try {
            $ciudadanos = $this->ciudadanoService->getCiudadanosSinHogar();
            
            return $this->ok('Ciudadanos sin hogar obtenidos exitosamente', $ciudadanos);
        } catch (\Exception $e) {
            Log::error('Error obteniendo ciudadanos sin hogar', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener ciudadanos sin hogar',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar ciudadanos en diferentes formatos (Excel, CSV, PDF)
     * 
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function export(Request $request)
    {
        try {
            $format = $request->get('format', 'xlsx');
            
            // Validar formato
            if (!in_array($format, ['xlsx', 'csv', 'pdf'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Formato no soportado. Use: xlsx, csv o pdf'
                ], 400);
            }

            // Obtener filtros
            $filtros = $request->only([
                'search',
                'tipo_identificacion_id',
                'identificacion',
                'genero_id',
                'id_estado_civil',
                'pais_id',
                'departamento_id',
                'ciudad_id',
                'barrio_id',
                'id_zona',
                'id_comuna',
                'id_grupo_etnico',
                'id_nivel_educativo',
                'id_situacion_laboral',
                'id_nivel_ingresos',
                'estrato',
                'discapacidad_id',
                'id_regimen_salud',
                'id_pension',
                'estado'
            ]);

            $timestamp = date('YmdHis');

            // Registrar en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'Ciudadano',
                'operation' => 'export',
                'action' => 'export',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [
                    'formato' => $format,
                    'filtros' => $filtros
                ],
            ]);

            // Exportar según formato
            if ($format === 'xlsx') {
                return \Maatwebsite\Excel\Facades\Excel::download(
                    new \App\Exports\CiudadanosExport($filtros),
                    "ciudadanos_{$timestamp}.xlsx"
                );
            } elseif ($format === 'csv') {
                return \Maatwebsite\Excel\Facades\Excel::download(
                    new \App\Exports\CiudadanosExport($filtros),
                    "ciudadanos_{$timestamp}.csv",
                    \Maatwebsite\Excel\Excel::CSV
                );
            } elseif ($format === 'pdf') {
                // Para PDF, generamos usando el servicio
                $pdf = $this->ciudadanoService->generarPDFListado($filtros);
                
                return response($pdf, 200)
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', "attachment; filename=\"ciudadanos_listado_{$timestamp}.pdf\"");
            }

        } catch (\Exception $e) {
            Log::error('Error exportando ciudadanos', [
                'format' => $request->get('format'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al exportar: ' . $e->getMessage()
            ], 500);
        }
    }
}
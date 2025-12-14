<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DocumentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DocumentoController extends Controller
{
    protected $documentoService;

    public function __construct(DocumentoService $documentoService)
    {
        $this->documentoService = $documentoService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['junta_id', 'search', 'estado_id', 'fecha_inicio', 'fecha_fin', 'tipo_id']);
        $documentos = $this->documentoService->getAllDocumentos($filters);
        return response()->json(['success' => true, 'data' => $documentos]);
    }

    public function store(Request $request)
    {
        if (!$request->user()->can('documentos.crear')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos para crear documentos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191|unique:gj_doc_documentos,name',
            'id_tipo_documento' => 'required|exists:gj_doc_tipos_documento,id',
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $documento = $this->documentoService->createDocumento($request->all(), $request->file('file'));
            return response()->json(['success' => true, 'data' => $documento, 'message' => 'Documento registrado y asegurado en Blockchain'], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar errores de base de datos específicos y mostrar mensajes amigables
            $errorCode = $e->errorInfo[1];
            if ($errorCode == 1062) {
                return response()->json(['success' => false, 'message' => 'Ya existe un documento con este nombre.'], 409);
            }
            // Log del error real para debugging interno
            \Illuminate\Support\Facades\Log::error('Error BD Documentos: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error en la base de datos. Por favor intente nuevamente.'], 500);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error General Documentos: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ocurrió un error inesperado: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $documento = $this->documentoService->getDocumentoConDetalle($id);
            
            if (!$documento) {
                return response()->json(['success' => false, 'message' => 'Documento no encontrado'], 404);
            }

            return response()->json(['success' => true, 'data' => $documento]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error obteniendo detalle: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al obtener detalle'], 500);
        }
    }

    public function firmar(Request $request, $id)
    {
        if (!$request->user()->can('documentos.firmar')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos para firmar documentos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'comentario' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $resultado = $this->documentoService->firmarDocumento($id, $request->comentario);
            
            return response()->json([
                'success' => true, 
                'message' => 'Firma digital registrada correctamente en blockchain',
                'contratos_ejecutados' => $resultado['contratos_ejecutados'] ?? 0,
                'data' => $resultado['firma']
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1] ?? null;
            if ($errorCode == 1062) {
                return response()->json(['success' => false, 'message' => 'Ya has firmado este documento anteriormente.'], 409);
            }
            \Illuminate\Support\Facades\Log::error('Error BD Firma: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error en la base de datos.'], 500);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error Firma Documento: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        if (!$request->user()->can('documentos.editar')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos para editar documentos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status_id' => 'required|integer|exists:gj_doc_estados_documentos,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $documento = $this->documentoService->updateStatus($id, $request->status_id);
            return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente', 'data' => $documento]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error actualizando estado: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar estado'], 500);
        }
    }

    public function newVersion(Request $request, $id)
    {
        if (!$request->user()->can('documentos.nuevaversion')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos para crear nuevas versiones'], 403);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'name' => 'nullable|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $documento = $this->documentoService->createNewVersion($id, $request->all(), $request->file('file'));
            return response()->json(['success' => true, 'message' => 'Nueva versión registrada correctamente', 'data' => $documento]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creando nueva versión: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al crear nueva versión: ' . $e->getMessage()], 500);
        }
    }
}

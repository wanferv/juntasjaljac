<?php

namespace App\Services;

use App\Repositories\DocumentoRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DocumentoService
{
    protected $documentoRepository;
    protected $blockchainService;

    public function __construct(DocumentoRepository $documentoRepository, BlockchainService $blockchainService)
    {
        $this->documentoRepository = $documentoRepository;
        $this->blockchainService = $blockchainService;
    }

    public function getAllDocumentos($filters)
    {
        return $this->documentoRepository->getAll($filters);
    }

    public function createDocumento($data, $file)
    {
        // 1. Guardar archivo
        $path = $file->store('documentos', 'public');
        
        // 2. Calcular Hash del archivo
        $fileHash = hash_file('sha256', storage_path('app/public/' . $path));

        // 3. Preparar datos para BD
        $documentData = [
            'name' => $data['name'],
            'anexo_documento' => $path,
            'hash' => $fileHash,
            'id_tipo_documento' => $data['id_tipo_documento'],
            'id_junta' => $data['id_junta'],
            'version' => 1,
            'id_user_registro' => Auth::id(),
            'id_estado_documento' => 1, // Valido
        ];

        // 4. Guardar en BD
        $documento = $this->documentoRepository->create($documentData);

        // 5. Registrar en Blockchain
        $blockchainData = [
            'documento_id' => $documento->id,
            'file_hash' => $fileHash,
            'user_id' => Auth::id(),
            'action' => 'CREATE'
        ];
        
        $this->blockchainService->createBlock($blockchainData);

        // 6. Disparar evento para ejecutar contratos inteligentes
        event(new \App\Events\DocumentoCreado($documento));

        return $documento;
    }

    public function updateDocumento($documentoId, $data)
    {
        $documento = $this->documentoRepository->find($documentoId);
        
        if (!$documento) {
            throw new \Exception("Documento no encontrado");
        }

        $documento->update($data);

        // Registrar actualización en Blockchain
        $blockchainData = [
            'documento_id' => $documento->id,
            'file_hash' => $documento->hash,
            'user_id' => Auth::id(),
            'action' => 'UPDATE',
            'changes' => $data
        ];
        
        $this->blockchainService->createBlock($blockchainData);

        // Disparar evento para ejecutar contratos
        event(new \App\Events\DocumentoActualizado($documento));

        return $documento;
    }

    public function getDocumentoConDetalle($documentoId)
    {
        $documento = $this->documentoRepository->find($documentoId);
        
        if (!$documento) {
            return null;
        }

        // Cargar relaciones necesarias (sin blockchainRecords que no tiene foreign key)
        $documento->load([
            'tipoDocumento',
            'estadoDocumento',
            'junta',
            'firmas.firmante'
        ]);

        // Obtener ejecuciones de contratos desde el servicio
        $contratoService = app(\App\Services\ContratoService::class);
        $ejecuciones = $contratoService->obtenerHistorialEjecuciones($documentoId);

        return [
            'id' => $documento->id,
            'name' => $documento->name,
            'hash' => $documento->hash,
            'anexo_documento' => $documento->anexo_documento,
            'tipo_documento' => $documento->tipoDocumento,
            'estado_documento' => $documento->estadoDocumento,
            'junta' => $documento->junta,
            'firmas' => $documento->firmas,
            'contratos_ejecuciones' => $ejecuciones,
            'created_at' => $documento->created_at,
        ];
    }

    public function firmarDocumento($documentoId, $comentario = null)
    {
        $documento = $this->documentoRepository->find($documentoId);
        
        if (!$documento) {
            throw new \Exception("Documento no encontrado");
        }

        // Crear firma digital
        $firma = \App\Models\FirmaDigital::create([
            'id_documento' => $documentoId,
            'id_usuario_firmante' => Auth::id(),
            'hash_firma' => \App\Models\FirmaDigital::generarHashFirma($documentoId, Auth::id()),
            'comentario' => $comentario,
            'firmado_at' => now()
        ]);

        // Registrar en Blockchain
        $blockchainData = [
            'documento_id' => $documentoId,
            'file_hash' => $documento->hash,
            'user_id' => Auth::id(),
            'action' => 'DIGITAL_SIGNATURE',
            'firma_hash' => $firma->hash_firma
        ];
        
        $this->blockchainService->createBlock($blockchainData);

        // Disparar evento para ejecutar contratos (especialmente multi-firma)
        event(new \App\Events\DocumentoActualizado($documento->fresh()));

        // Ejecutar contratos manualmente también
        $contratoService = app(\App\Services\ContratoService::class);
        $resultados = $contratoService->ejecutarContratosParaDocumento($documento->fresh(), 'firma_digital');

        return [
            'firma' => $firma,
            'contratos_ejecutados' => count($resultados)
        ];
    }

    public function updateStatus($id, $statusId)
    {
        $documento = $this->documentoRepository->find($id);
        
        $documento->update(['id_estado_documento' => $statusId]);

        // Registrar cambio de estado en Blockchain
        $blockchainData = [
            'documento_id' => $documento->id,
            'file_hash' => $documento->hash,
            'user_id' => Auth::id(),
            'action' => 'STATUS_CHANGE',
            'details' => "Estado cambiado a ID: $statusId"
        ];
        
        $this->blockchainService->createBlock($blockchainData);

        return $documento;
    }

    public function createNewVersion($id, $data, $file)
    {
        $oldDocumento = $this->documentoRepository->find($id);
        
        // Descontinuar documento anterior (Estado 2 = Descontinuado)
        $oldDocumento->update(['id_estado_documento' => 2]);

        // 1. Guardar nuevo archivo
        $path = $file->store('documentos', 'public');
        
        // 2. Calcular Hash del archivo
        $fileHash = hash_file('sha256', storage_path('app/public/' . $path));

        // 3. Preparar datos para nuevo documento
        $newDocumentData = [
            'name' => $data['name'] ?? $oldDocumento->name,
            'anexo_documento' => $path,
            'hash' => $fileHash,
            'id_tipo_documento' => $oldDocumento->id_tipo_documento,
            'id_junta' => $oldDocumento->id_junta,
            'version' => $oldDocumento->version + 1,
            'id_user_registro' => Auth::id(),
            'id_estado_documento' => 1, // Nuevo documento nace como Válido
        ];

        // 4. Guardar en BD
        $newDocumento = $this->documentoRepository->create($newDocumentData);

        // 5. Registrar en Blockchain (Vinculando con versión anterior)
        $blockchainData = [
            'documento_id' => $newDocumento->id,
            'file_hash' => $fileHash,
            'user_id' => Auth::id(),
            'action' => 'NEW_VERSION',
            'previous_version_id' => $oldDocumento->id,
            'version' => $newDocumento->version
        ];
        
        $this->blockchainService->createBlock($blockchainData);

        // 6. Disparar evento
        event(new \App\Events\DocumentoCreado($newDocumento));

        return $newDocumento;
    }
}

<?php

namespace App\Services\Validation\Contracts;

use App\Models\Ciudadano;

/**
 * Contrato para validadores de identidad gubernamentales
 */
interface IdentityValidatorInterface
{
    /**
     * Valida la identidad de un ciudadano contra la base de datos gubernamental
     *
     * @param Ciudadano $ciudadano
     * @return array Resultado de la validación con estructura:
     *   [
     *     'valido' => bool,
     *     'coincidencia' => float (0-100),
     *     'datos_validador' => array,
     *     'discrepancias' => array,
     *     'mensaje' => string
     *   ]
     */
    public function validate(Ciudadano $ciudadano): array;

    /**
     * Verifica si el servicio está disponible
     *
     * @return bool
     */
    public function isAvailable(): bool;

    /**
     * Obtiene el nombre del proveedor
     *
     * @return string
     */
    public function getProviderName(): string;
}

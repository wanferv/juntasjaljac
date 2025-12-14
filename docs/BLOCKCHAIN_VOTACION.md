# Documentación Técnica: Blockchain y Contratos Inteligentes en Votaciones

## 1. Introducción y Arquitectura

El módulo de Votaciones Electrónicas de **JuntasLC** utiliza una arquitectura híbrida que combina la eficiencia de una base de datos relacional (MySQL) con la seguridad e inmutabilidad de una **Blockchain Privada (Permissioned Blockchain)** implementada en la capa de aplicación.

Esta arquitectura garantiza:
1.  **Integridad**: Los votos no pueden ser modificados una vez registrados.
2.  **Transparencia**: Cada acción crítica genera una huella criptográfica verificable.
3.  **Auditoría**: Posibilidad de reconstruir el historial completo de la votación paso a paso.

## 2. Estructura de la Blockchain

La cadena de bloques se almacena en la tabla `gup_vot_blockchain` (o similar, gestionada por el modelo `BlockchainBlock`). Cada bloque contiene la siguiente estructura de datos:

| Campo | Descripción |
| :--- | :--- |
| **Index** | Número secuencial del bloque (Altura del bloque). |
| **Timestamp** | Fecha y hora exacta de creación (UTC). |
| **Data** | Carga útil del bloque (JSON). Contiene el voto o el boletín. |
| **Previous Hash** | El hash SHA-256 del bloque anterior. Esto crea el encadenamiento. |
| **Nonce** | Número aleatorio utilizado para la generación del hash (Proof of Work simplificado). |
| **Hash** | Identificador criptográfico único de este bloque. |

### Algoritmo de Hashing
Se utiliza **SHA-256** para generar los hashes. La fórmula de generación es:

```php
Hash = SHA256( Index + PreviousHash + Timestamp + JSON(Data) + Nonce )
```

Cualquier cambio, por mínimo que sea, en los datos de un voto histórico cambiaría su hash, lo que a su vez invalidaría el `Previous Hash` del siguiente bloque, rompiendo la cadena y alertando de la manipulación.

## 3. "Smart Contracts" (Lógica de Negocio)

En este sistema, los "Contratos Inteligentes" no son scripts de Solidity (como en Ethereum), sino **Reglas de Negocio Inmutables** implementadas en la capa de servicio (`VotacionService` y `BlockchainService`). Estas reglas se ejecutan automáticamente antes de escribir cualquier bloque.

### Reglas del Contrato de Votación:

1.  **Regla de Unicidad (Double-Spending Prevention)**:
    *   *Lógica*: Antes de procesar un voto, el sistema verifica criptográficamente y en base de datos si el `user_id` o el `token` ya han emitido una transacción para la `votacion_id` específica.
    *   *Resultado*: Rechazo inmediato si ya existe participación.

2.  **Regla de Integridad del Voto**:
    *   *Lógica*: El voto se empaqueta en una estructura JSON que incluye el `opcion_id` y un `nonce` aleatorio.
    *   *Acción*: Se genera un hash del voto (`hash_voto`) que sirve como recibo digital para el usuario. Este hash se almacena en el bloque, asegurando que el sentido del voto no pueda cambiarse sin romper la consistencia del bloque.

3.  **Regla de Inmutabilidad de Boletines**:
    *   *Lógica*: Al generar un boletín parcial, el sistema toma una "foto" de los resultados actuales.
    *   *Acción*: Crea un bloque especial de tipo `BOLETIN_PARCIAL`. El hash de este bloque se imprime en el PDF. Esto certifica que los resultados mostrados en el papel eran exactamente esos en ese momento del tiempo.

## 4. Flujos de Proceso

### A. Emisión del Voto (Transacción)

1.  **Solicitud**: El usuario envía su intención de voto (ID Opción).
2.  **Validación (Smart Contract)**:
    *   ¿La votación está activa?
    *   ¿El usuario tiene permisos?
    *   ¿El usuario YA votó? (Si sí -> Error).
3.  **Minería (Creación de Bloque)**:
    *   Se obtiene el hash del último bloque (`LastHash`).
    *   Se construye el paquete de datos: `{ type: 'VOTO', votacion_id: 1, hash_voto: '...', opcion_id: 5 }`.
    *   Se calcula el nuevo Hash.
4.  **Persistencia**:
    *   Se guarda el bloque en `gup_vot_blockchain`.
    *   Se actualizan los contadores en las tablas relacionales (para velocidad de consulta).

### B. Generación de Boletín (Checkpoint)

1.  **Solicitud**: El administrador solicita un boletín parcial.
2.  **Cálculo**: El sistema cuenta los votos actuales.
3.  **Sellado de Tiempo**:
    *   Se crea un bloque con `{ type: 'BOLETIN_PARCIAL', resultados: [...], timestamp: NOW() }`.
    *   Este bloque queda permanentemente en la cadena.
4.  **Emisión**: Se genera el PDF incrustando el `Hash` y el `Index` del bloque recién creado.

## 5. Verificación de la Cadena

Para auditar la elección, se puede ejecutar un script que recorra la tabla `gup_vot_blockchain` desde el bloque 0 (Génesis) hasta el final:

1.  Tomar el Bloque N.
2.  Recalcular su hash usando sus datos (`index`, `prev_hash`, `data`, etc.).
3.  Comparar el hash calculado con el hash almacenado.
4.  Verificar que el `previous_hash` del Bloque N coincida con el `hash` del Bloque N-1.

Si todas las verificaciones pasan, la elección es matemáticamente válida y no ha sido manipulada.

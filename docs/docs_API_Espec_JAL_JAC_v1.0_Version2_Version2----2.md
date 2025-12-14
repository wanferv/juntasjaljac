# ESPECIFICACIÓN DE APIs  
# Y PROTOCOLOS DE COMUNICACIÓN

Aplicación de Gestión de Juntas (JAL/JAC)

Versión 1.0  
Noviembre 2025

Ecosistema Digital Distrital  
Santiago de Cali


## 1. Introducción
Este documento especifica las APIs RESTful para la gestión de Juntas Administradoras Locales (JAL) y Juntas de Acción Comunal (JAC), incluyendo endpoints, métodos HTTP, parámetros, formatos de respuesta, códigos de estado y protocolos de comunicación. Se alinea a los requerimientos funcionales, reglas de negocio, no funcionales, modelo de datos y casos de uso suministrados.

### 1.1 Propósito
Proveer una especificación completa y sin ambigüedades para equipos frontend, integradores y proveedores externos que deban interactuar con la plataforma JAL/JAC.

### 1.2 Convenciones
- Base URL (referencial por ambiente): https://api.jal-jac.cali.gov.co
- Formato de datos: JSON (Content-Type: application/json)
- Codificación: UTF-8
- Autenticación: Bearer token JWT (OIDC/OAuth2) en header Authorization
- Versionado: Incluido en la URL (/api/v1/…)
- Fechas: ISO 8601 (YYYY-MM-DDTHH:mm:ssZ)
- Paginación: page y per_page
- Ordenamiento: sort (ej: sort=-created_at para desc); múltiples campos separados por coma
- Filtros: por query params estandarizados (search, estado, rango de fechas, etc.)
- Exportes: CSV/XLSX/PDF; respuesta incluye hash y timestamp (RN-08)

### 1.3 Alcance (módulos cubiertos)
- Autenticación y Autorización (SSO/MFA, RBAC)
- Usuarios y Roles (RBAC)
- Miembros y Validación de Identidad
- Credencial Digital QR (ciclo de vida)
- Juntas
- Dignatarios
- Actas (gestión documental, versión, hash; anclaje)
- Proyectos y Comentarios/Calificaciones (moderación)
- Tickets/Solicitudes Ciudadanas (SLA, evidencias)
- Agenda/Convocatorias
- Votaciones electrónicas y Resultados (voto secreto)
- PAE (opcional v1.1)
- Dashboard/Reportes
- Alertas Operativas
- Auditoría Inmutable
- Interoperabilidad (OpenAPI, Webhooks HMAC)

---

## 2. Autenticación y Autorización

### 2.1 Endpoint: Verificar MFA
POST /auth/verify-mfa  
Verifica el código MFA cuando el inicio de sesión lo requiere.

Request Body:
```json
{
  "mfa_token": "temporary-token-for-mfa-verification",
  "code": "123456"
}
```

Response 200 OK:
```json
{
  "token": "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...",
  "expires_in": 28800,
  "user": {
    "id": "uuid",
    "username": "string",
    "email": "string",
    "roles": ["rol1", "rol2"]
  },
  "permissions": ["miembros:create", "votaciones:manage"]
}
```

Errors:
- 400 Bad Request: Datos incompletos
- 401 Unauthorized: Código MFA inválido/expirado
- 410 Gone: mfa_token expirado
- 503 Service Unavailable: sci-auth no disponible


### 2.2 Endpoint: Iniciar Sesión
POST /auth/login  
Autentica un usuario y devuelve token JWT.

Request Body:
```json
{
  "username": "string",
  "password": "string"
}
```

Response 200 OK (sin MFA):
```json
{
  "token": "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...",
  "expires_in": 28800,
  "user": {
    "id": "uuid",
    "username": "string",
    "email": "string",
    "roles": ["rol1", "rol2"]
  },
  "permissions": ["beneficiarios:create", "inventarios:read"]
}
```

Response 200 OK (con MFA requerido):
```json
{
  "mfa_required": true,
  "mfa_token": "temporary-token-for-mfa-verification"
}
```

Errors:
- 400 Bad Request: Datos incompletos
- 401 Unauthorized: Credenciales inválidas
- 423 Locked: Cuenta bloqueada por intentos fallidos
- 503 Service Unavailable: sci-auth no disponible


### 2.3 Endpoint: Refresh Token
POST /auth/refresh  
Renueva el token de acceso.

Headers: Authorization: Bearer {token}

Response 200 OK:
```json
{
  "token": "new-jwt...",
  "expires_in": 28800
}
```

Errors:
- 401 Unauthorized: Token inválido/expirado
- 503 Service Unavailable: sci-auth no disponible


### 2.4 Endpoint: Cerrar Sesión
POST /auth/logout  
Invalida el token actual.

Headers: Authorization: Bearer {token}

Response 204 No Content

Errors:
- 401 Unauthorized: Token ausente/incorrecto


### 2.5 Endpoint: Usuario Actual
GET /auth/me  
Devuelve el perfil autenticado y permisos efectivos.

Headers: Authorization: Bearer {token}

Response 200 OK:
```json
{
  "id": "uuid",
  "username": "string",
  "email": "string",
  "roles": ["rol1"],
  "permissions": ["miembros:view", "dignatarios:update"]
}
```

Errors:
- 401 Unauthorized

---

## 3. Usuarios y Roles (RBAC)

### 3.1 Endpoint: Listar Usuarios
GET /api/v1/users

Query params: page, per_page, search, sort

Response 200 OK:
```json
{
  "data": [
    { "id":"uuid","email":"u@cali.gov.co","nombre":"..." }
  ],
  "meta": { "current_page":1,"per_page":20,"total":1,"last_page":1 }
}
```

Errors:
- 401 Unauthorized
- 403 Forbidden: Permiso insuficiente


### 3.2 Endpoint: Crear Usuario
POST /api/v1/users

Request Body:
```json
{
  "email":"user@cali.gov.co",
  "nombre":"Nombre",
  "password":"********",
  "roles":["admin"]
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","email":"user@cali.gov.co","roles":["admin"] } }
```

Errors:
- 400 Bad Request
- 409 Conflict: Email duplicado
- 422 Unprocessable Entity: Validaciones


### 3.3 Endpoint: Asignar Roles a Usuario
POST /api/v1/users/{user}/roles

Request Body:
```json
{ "roles": ["admin","gestor"] }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","roles":["admin","gestor"] } }
```

Errors:
- 404 Not Found
- 403 Forbidden

---

## 4. Miembros (FR-01, FR-02, RN-01)

### 4.1 Endpoint: Crear Miembro (Inscripción)
POST /api/v1/miembros

Request Body:
```json
{
  "usuario_id": "uuid",
  "junta_id": "uuid",
  "tipo_documento": "CC",
  "numero_documento": "1234567890",
  "nombres": "Ana",
  "apellidos": "Ruiz",
  "contacto": { "telefono": "+57...", "email": "ana@..." },
  "consentimiento": true
}
```

Response 201 Created:
```json
{
  "data": { "id":"uuid","estado":"PENDIENTE_VALIDACION","junta_id":"uuid" }
}
```

Errors:
- 401 Unauthorized
- 409 Conflict: Documento ya afiliado a la Junta (RN-01)
- 422 Unprocessable Entity: Validaciones


### 4.2 Endpoint: Validar Identidad
POST /api/v1/miembros/{id}/validar-identidad

Request Body:
```json
{ "fuente":"RNEC","resultado":"VALIDO","evidencia":"ticket-123" }
```

Response 200 OK:
```json
{ "data": { "estado":"VALIDADO" } }
```

Errors:
- 400 Bad Request
- 404 Not Found (miembro)
- 503 Service Unavailable: servicio de identidad


### 4.3 Endpoint: Listar Miembros
GET /api/v1/miembros?junta_id=&estado=&search=&page=&per_page=

Response 200 OK:
```json
{ "data":[{"id":"uuid","estado":"VALIDADO"}], "meta": { "current_page":1,"per_page":20,"total":1,"last_page":1 } }
```

Errors:
- 401 Unauthorized
- 403 Forbidden


### 4.4 Endpoint: Cambiar Estado de Miembro
PATCH /api/v1/miembros/{id}/estado

Request Body:
```json
{ "estado": "ACTIVO" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"ACTIVO" } }
```

Errors:
- 404 Not Found
- 422 Unprocessable Entity (estado inválido)

---

## 5. Credencial Digital QR (FR-03)

### 5.1 Endpoint: Emitir Credencial
POST /api/v1/miembros/{id}/credencial

Request Body:
```json
{ "formato":"PNG", "validez_horas": 8760 }
```

Response 201 Created:
```json
{
  "data": {
    "credencial_id":"uuid",
    "estado":"ACTIVA",
    "qr_url":"https://.../q/uuid.png",
    "metadata":{ "emitida_en":"2025-11-18T12:00:00Z" }
  }
}
```

Errors:
- 409 Conflict: Miembro no VALIDADO
- 404 Not Found


### 5.2 Endpoint: Cambiar Estado de Credencial
PATCH /api/v1/credenciales/{credencial_id}/estado

Request Body:
```json
{ "estado":"SUSPENDIDA" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"SUSPENDIDA" } }
```

Errors:
- 404 Not Found
- 422 Unprocessable Entity

---

## 6. Juntas (FR-04)

### 6.1 Endpoint: Crear Junta
POST /api/v1/juntas

Request Body:
```json
{ "tipo":"JAC", "nombre":"JAC La Rivera", "territorio":"Comuna 8", "estado":"ACTIVA" }
```

Response 201 Created:
```json
{ "data": { "id":"uuid","tipo":"JAC","estado":"ACTIVA" } }
```

Errors:
- 422 Unprocessable Entity
- 409 Conflict (duplicado)


### 6.2 Endpoint: Listar Juntas
GET /api/v1/juntas?tipo=JAC|JAL&territorio=&estado=&page=&per_page=

Response 200 OK:
```json
{ "data":[{"id":"uuid","tipo":"JAC"}], "meta":{"current_page":1,"per_page":20,"total":1,"last_page":1} }
```

Errors:
- 401 Unauthorized


### 6.3 Endpoint: Actualizar Junta
PUT /api/v1/juntas/{id}

Request Body:
```json
{ "nombre":"JAC La Rivera - Norte", "estado":"ACTIVA" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","nombre":"JAC La Rivera - Norte"} }
```

Errors:
- 404 Not Found
- 422 Unprocessable Entity

---

## 7. Dignatarios (FR-05, RN-02)

### 7.1 Endpoint: Registrar Dignatario
POST /api/v1/dignatarios

Request Body:
```json
{
  "miembro_id": "uuid",
  "junta_id": "uuid",
  "cargo": "PRESIDENTE",
  "vigencia_inicio": "2025-01-01",
  "vigencia_fin": "2026-01-01",
  "acta_id": "uuid"
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","estado":"VIGENTE" } }
```

Errors:
- 422 Unprocessable Entity: Vigencia solapada (RN-02)
- 404 Not Found (miembro/junta/acta)


### 7.2 Endpoint: Listar Dignatarios Vigentes
GET /api/v1/dignatarios?junta_id=&cargo=&vigente=true

Response 200 OK:
```json
{ "data":[{"id":"uuid","cargo":"PRESIDENTE","vigente":true}] }
```

Errors:
- 401 Unauthorized

---

## 8. Actas (FR-06, RN-05, FR-07)

### 8.1 Endpoint: Subir Acta
POST /api/v1/actas  
Content-Type: multipart/form-data

Form fields:
- junta_id (uuid)
- fecha (YYYY-MM-DD)
- archivo (pdf)
- hash (sha256 del binario)
- comentario? (string)

Response 201 Created:
```json
{
  "data": {
    "id":"uuid","version":1,"hash":"sha256:...","urlDoc":"https://.../actas/uuid.pdf"
  }
}
```

Errors:
- 415 Unsupported Media Type
- 422 Unprocessable Entity (hash inválido)


### 8.2 Endpoint: Descargar Acta
GET /api/v1/actas/{id}/descargar

Response 200 OK: application/pdf (binary)

Errors:
- 404 Not Found
- 403 Forbidden


### 8.3 Endpoint: Anclaje en Blockchain (opcional)
POST /api/v1/blockchain/anchor

Request Body:
```json
{ "entidad":"ACTA", "entidad_id":"uuid", "hash":"sha256:..." }
```

Response 200 OK:
```json
{ "tx_id":"0x...","network":"polygon","timestamp":"2025-11-18T12:00:00Z" }
```

Errors:
- 400 Bad Request
- 503 Service Unavailable (servicio blockchain)

---

## 9. Proyectos (FR-08) y Comentarios (FR-09, RN-06)

### 9.1 Endpoint: Crear Proyecto
POST /api/v1/proyectos

Request Body:
```json
{
  "junta_id":"uuid",
  "titulo":"Parque Lineal",
  "estado":"EN_CURSO",
  "presupuesto": 1000000,
  "cronograma": { "inicio":"2025-12-01","fin":"2026-06-30" }
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","estado":"EN_CURSO" } }
```

Errors:
- 422 Unprocessable Entity


### 9.2 Endpoint: Comentario/Calificación
POST /api/v1/proyectos/{id}/comentarios

Request Body:
```json
{ "autor":"anon","texto":"Me gusta","calificacion":5 }
```

Response 201 Created:
```json
{ "data": { "id":"uuid","moderado":false } }
```

Errors:
- 400 Bad Request
- 404 Not Found (proyecto)


### 9.3 Endpoint: Moderar Comentario
PATCH /api/v1/comentarios/{id}/moderar

Request Body:
```json
{ "moderado": true, "motivo":"lenguaje ofensivo" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","moderado":true,"motivo":"lenguaje ofensivo" } }
```

Errors:
- 404 Not Found
- 403 Forbidden

---

## 10. Tickets / Solicitudes (FR-10, RN-07)

### 10.1 Endpoint: Crear Ticket
POST /api/v1/tickets

Request Body:
```json
{
  "tipo":"PETICION",
  "categoria":"Mantenimiento",
  "junta_id":"uuid",
  "contacto":{"nombre":"Ana","email":"ana@...","telefono":"+57..."},
  "descripcion":"Detalle del caso",
  "evidencias":[ "https://.../evi1.jpg" ]
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","radicado":"TCK-2025-0001","estado":"ABIERTO" } }
```

Errors:
- 422 Unprocessable Entity (RN-07: máx 5 evidencias)
- 400 Bad Request


### 10.2 Endpoint: Cambiar Estado Ticket
PATCH /api/v1/tickets/{id}/estado

Request Body:
```json
{ "estado":"CERRADO","resolucion":"Solución aplicada" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"CERRADO" } }
```

Errors:
- 404 Not Found
- 409 Conflict (cierre inválido por SLA/flujo)

---

## 11. Convocatorias (FR-11)

### 11.1 Endpoint: Crear Convocatoria
POST /api/v1/convocatorias

Request Body:
```json
{ "junta_id":"uuid","asunto":"Sesión Extraordinaria","inicio":"2025-12-01T15:00:00Z","fin":"2025-12-01T17:00:00Z","estado":"BORRADOR" }
```

Response 201 Created:
```json
{ "data": { "id":"uuid","estado":"BORRADOR" } }
```

Errors:
- 422 Unprocessable Entity


### 11.2 Endpoint: Publicar Convocatoria
PATCH /api/v1/convocatorias/{id}/publicar

Request Body:
```json
{ "estado":"PUBLICADA" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"PUBLICADA" } }
```

Errors:
- 404 Not Found
- 409 Conflict (fechas inválidas)

---

## 12. Votaciones Electrónicas (FR-12, RN-03, RN-04, RN-09)

### 12.1 Endpoint: Configurar Votación
POST /api/v1/votaciones

Request Body:
```json
{
  "junta_id":"uuid",
  "titulo":"Elección Comité",
  "pregunta":"¿Aprueba?",
  "opciones":[ {"id":"A","texto":"Sí"}, {"id":"B","texto":"No"} ],
  "inicio":"2025-11-20T12:00:00Z",
  "fin":"2025-11-21T12:00:00Z",
  "padron":[ "miembro_uuid_1", "miembro_uuid_2" ],
  "modo":"SECRETO"
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","estado":"PROGRAMADA" } }
```

Errors:
- 422 Unprocessable Entity
- 409 Conflict (ventana inválida)


### 12.2 Endpoint: Abrir Votación
PATCH /api/v1/votaciones/{id}/abrir

Request Body:
```json
{ "estado":"EN_CURSO" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"EN_CURSO" } }
```

Errors:
- 409 Conflict (ya abierta)
- 404 Not Found


### 12.3 Endpoint: Emitir Voto (Secreto)
POST /api/v1/votaciones/{id}/votos

Headers: Authorization: Bearer {token}

Request Body:
```json
{
  "opcion_id":"A",
  "nonce":"base64-random",
  "firmas": { "hmac":"...", "pk":"..." }
}
```

Response 201 Created:
```json
{ "data": { "voto_id":"uuid","aceptado":true } }
```

Errors:
- 403 Forbidden: Fuera de ventana
- 409 Conflict: Duplicidad de voto (RN-03)
- 422 Unprocessable Entity: Opción inválida
- 401 Unauthorized


### 12.4 Endpoint: Cerrar y Contar
PATCH /api/v1/votaciones/{id}/cerrar

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"CERRADA" } }
```

POST /api/v1/votaciones/{id}/conteo

Response 200 OK:
```json
{ "data": { "conteo": { "A":80, "B":40 }, "hash_resultado":"sha256:..." } }
```

Errors:
- 409 Conflict (no EN_CURSO / conteo ya ejecutado)


### 12.5 Endpoint: Resultados
GET /api/v1/votaciones/{id}/resultados

Response 200 OK:
```json
{
  "data": {
    "total_votos": 120,
    "opciones": [
      { "id":"A","texto":"Sí","votos":80,"porcentaje":66.67 },
      { "id":"B","texto":"No","votos":40,"porcentaje":33.33 }
    ],
    "estado":"CERRADA",
    "hash_resultado":"sha256:...",
    "publicado": true
  }
}
```

Errors:
- 409 Conflict: Votación no CERRADA (RN-09)
- 404 Not Found

---

## 13. PAE (opcional v1.1) (FR-14, RN-10)

### 13.1 Endpoint: Validar Beneficiario PAE
POST /api/v1/pae/beneficiarios/validar

Request Body:
```json
{ "doc":"123","programa":"ALMUERZO_ESCOLAR","periodo":"2025-2" }
```

Response 200 OK:
```json
{ "data": { "resultado":"VALIDO","evidencia":"ticket-xyz" } }
```

Errors:
- 503 Service Unavailable (fuente externa)


### 13.2 Endpoint: Registrar Entrega PAE
POST /api/v1/pae/entregas

Request Body:
```json
{ "beneficiario_id":"uuid","fecha":"2025-11-20","evidenciaUrl":"https://.../foto.jpg" }
```

Response 201 Created:
```json
{ "data": { "id":"uuid","beneficiario_id":"uuid","fecha":"2025-11-20" } }
```

Errors:
- 409 Conflict: Beneficiario duplicado por programa/periodo (RN-10)
- 404 Not Found

---

## 14. Dashboard y Reportes (FR-15)

### 14.1 Endpoint: KPIs
GET /api/v1/dashboard/kpis?junta_id=&desde=&hasta=

Response 200 OK:
```json
{
  "data": {
    "miembros_activos": 1234,
    "votos_emitidos": 450,
    "tickets_abiertos": 12
  }
}
```

Errors:
- 401 Unauthorized


### 14.2 Endpoint: Exportes
GET /api/v1/reportes/miembros/export.csv|xlsx|pdf

Response 200 OK:
```json
{ "file_url":"https://.../rep.csv","hash":"sha256:...","timestamp":"2025-11-18T12:00:00Z" }
```

Errors:
- 403 Forbidden
- 503 Service Unavailable (generador)

---

## 15. Alertas Operativas (FR-16)

### 15.1 Endpoint: Crear Alerta
POST /api/v1/alertas

Request Body:
```json
{
  "tipo":"DUPLICIDAD_VOTO",
  "severidad":"ALTA",
  "entidadTipo":"VOTACION",
  "entidadId":"uuid",
  "descripcion":"Intento de voto duplicado detectado"
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","estado":"ABIERTA" } }
```

Errors:
- 422 Unprocessable Entity


### 15.2 Endpoint: Cambiar Estado de Alerta
PATCH /api/v1/alertas/{id}/estado

Request Body:
```json
{ "estado":"EN_GESTION","nota":"Asignada a operador" }
```

Response 200 OK:
```json
{ "data": { "id":"uuid","estado":"EN_GESTION" } }
```

Errors:
- 404 Not Found


### 15.3 Endpoint: Listar Alertas
GET /api/v1/alertas?tipo=&severidad=&estado=&entidadTipo=&entidadId=&page=&per_page=

Response 200 OK:
```json
{ "data":[{"id":"uuid","tipo":"DUPLICIDAD_VOTO","estado":"ABIERTA"}], "meta":{"current_page":1,"per_page":20,"total":1,"last_page":1} }
```

Errors:
- 401 Unauthorized

---

## 16. Auditoría Inmutable (FR-17)

### 16.1 Endpoint: Listar Auditoría
GET /api/v1/auditoria?tipo=&entidadTipo=&entidadId=&usuarioId=&desde=&hasta=&page=&per_page=

Response 200 OK:
```json
{
  "data":[
    {
      "id":"uuid","timestamp":"2025-11-18T12:00:00Z","tipo":"VOTO_EMITIDO",
      "entidadTipo":"VOTACION","entidadId":"uuid","trace_id":"uuid"
    }
  ],
  "meta":{"current_page":1,"per_page":20,"total":1,"last_page":1}
}
```

Errors:
- 401 Unauthorized


### 16.2 Endpoint: Obtener Evento de Auditoría
GET /api/v1/auditoria/{id}

Response 200 OK:
```json
{
  "id":"uuid","timestamp":"...","tipo":"ACTA_SUBIDA","usuarioId":"uuid",
  "entidadTipo":"ACTA","entidadId":"uuid","metadata":{"hash":"sha256:..."},
  "trace_id":"uuid"
}
```

Errors:
- 404 Not Found

---

## 17. Interoperabilidad: OpenAPI y Webhooks (FR-18)

### 17.1 Endpoint: OpenAPI (documentación)
GET /api/openapi.json | /api/openapi.yaml | /api/documentation

Response 200 OK: Especificación OpenAPI 3.0

Errors:
- 404 Not Found (si deshabilitado en prod)


### 17.2 Endpoint: Registrar Webhook HMAC
POST /api/v1/webhooks

Request Body:
```json
{
  "url":"https://partner.com/hooks/jal-jac",
  "eventos":[
    "miembro.creado","miembro.validado",
    "dignatario.creado","acta.subida",
    "votacion.abierta","voto.emitido","votacion.cerrada","resultado.publicado",
    "ticket.creado","alerta.creada"
  ],
  "secreto":"shared-secret"
}
```

Response 201 Created:
```json
{ "data": { "id":"uuid","url":"https://partner.com/hooks/jal-jac","activo":true } }
```

Errors:
- 422 Unprocessable Entity
- 409 Conflict (url duplicada)

Entrega (referencia):
- Header X-Webhook-Signature: sha256=HEX(hmac_sha256(secreto, raw_body))  
- Reintentos exponenciales hasta 24h; se recomienda Idempotency-Key.

---

## 18. Búsquedas, Filtros y Paginación (FR-19)
Parámetros estándar: page (default 1), per_page (default 20, máx 100), search, sort.  
Respuesta paginada:
```json
{
  "data":[...],
  "meta":{"current_page":1,"per_page":20,"total":150,"last_page":8,"from":1,"to":20},
  "links":{
    "first":"https://...page=1","last":"https://...page=8","prev":null,"next":"https://...page=2"
  }
}
```

---

## 19. Códigos de Estado HTTP
| Código | Nombre | Descripción |
|-------:|--------|-------------|
| 200 | OK | Solicitud exitosa |
| 201 | Created | Recurso creado exitosamente |
| 204 | No Content | Solicitud exitosa sin contenido |
| 400 | Bad Request | Solicitud malformada o datos inválidos |
| 401 | Unauthorized | Autenticación requerida o token inválido |
| 403 | Forbidden | Usuario sin permisos suficientes |
| 404 | Not Found | Recurso no encontrado |
| 409 | Conflict | Conflicto de estado (duplicado/flujo) |
| 415 | Unsupported Media Type | Tipo de contenido no soportado |
| 422 | Unprocessable Entity | Validación de datos falló |
| 429 | Too Many Requests | Límite de tasa excedido |
| 500 | Internal Server Error | Error interno |
| 503 | Service Unavailable | Servicio no disponible |

---

## 20. Formato Estándar de Errores
```json
{
  "error": {
    "code": "ERROR_CODE",
    "message": "Descripción legible del error",
    "details": { "campo1": ["Mensaje de validación 1"] },
    "trace_id": "uuid",
    "timestamp": "2025-11-18T12:00:00Z"
  }
}
```
Códigos sugeridos: VALIDATION_ERROR, UNAUTHORIZED, RATE_LIMIT_EXCEEDED, BUSINESS_RULE_VIOLATION.

---

## 21. Límites de Tasa (Rate Limiting)
- Usuarios autenticados: 1000 req/hora
- Público: 300 req/hora por IP
- /auth/login: 10 intentos/15 min por IP
- /votaciones/*/votos: 60 req/min por miembro

Headers: X-RateLimit-Limit, X-RateLimit-Remaining, X-RateLimit-Reset  
Exceso → 429 Too Many Requests + Retry-After.

---

## 22. Seguridad (NFR-03)
- OIDC/OAuth2 con tokens RS256; expiración 8h; refresh habilitable.
- TLS 1.2+ (recomendado 1.3). HSTS y CSP en frontend.
- RBAC (roles/permisos); principio de mínimo privilegio.
- Voto secreto: almacenar hash/nonce no reversible en vez de identificadores personales (RN-04).
- Hash de documentos/resultados (SHA-256); anclaje blockchain opcional.
- Sanitización/validación de archivos (PDF, imágenes) y antivirus.
- Logs JSON sin PII; masking en errores.

---

## 23. Versionado y Gobierno de API
- Versionado en ruta: /api/v1
- Compatibilidad: mantener versiones previas 12 meses tras nueva release
- Header de deprecación: X-API-Deprecated: true
- Contratos OpenAPI versionados (semver) y validados en CI/CD

Fin del documento (v1.0).
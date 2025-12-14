# DOCUMENTO DE  
# ARQUITECTURA DEL SOFTWARE

## Sistema de Gestión de JAL y JAC

Versión 1.0  
Noviembre 2025

Ecosistema Digital Distrital  
Santiago de Cali

---

## 1. Introducción
Este documento describe la arquitectura de la Aplicación de Gestión de JAL y JAC, incluyendo sus componentes principales, patrones arquitectónicos, decisiones de diseño, diagramas UML y especificaciones de APIs. Está orientado a desarrolladores, arquitectos y equipos técnicos responsables de la implementación, mantenimiento y evolución del sistema.

### 1.1 Propósito
Definir la estructura técnica del sistema para garantizar su escalabilidad, mantenibilidad, seguridad e interoperabilidad con el Sistema Central de Interoperabilidad (SCI) del Ecosistema Digital Distrital.

### 1.2 Alcance
Este documento cubre:
- Arquitectura general del sistema y sus módulos
- Patrones arquitectónicos aplicados
- Modelo de datos y diagramas de clases
- Diagramas de casos de uso
- Diagramas de secuencia para flujos críticos
- Especificación de APIs RESTful (resumen)
- Integración con el SCI
- Consideraciones de seguridad y cumplimiento

### 1.3 Referencias
- ERS - Especificación de Requerimientos del Software (JAL/JAC) v1.0
- Definición Técnica Estructura SCI v1.0
- Diagramas BPMN v1.0
- Historias de Usuario v1.0
- Lineamientos de seguridad: ISO 27001, OWASP Top 10, Habeas Data

---

## 2. Visión General de la Arquitectura

### 2.1 Arquitectura de Alto Nivel
El sistema adopta una arquitectura de microservicios (o servicios altamente modularizados) basada en APIs RESTful, organizada en capas e integrada con el SCI. Esto permite:
- Escalabilidad horizontal independiente por módulo
- Despliegue/actualización aislada de componentes
- Aislamiento de fallos y resiliencia
- Flexibilidad tecnológica por servicio
- Facilitación de mantenimiento y evolución

### 2.2 Capas de la Arquitectura
- Capa de Presentación:
  - Interfaz web responsive con Blade (Laravel), JavaScript y Tailwind CSS. Accesible desde navegadores modernos y dispositivos móviles. Integrada a sci-portal para SSO.
- Capa de API Gateway/ESB:
  - sci-gateway gestiona enrutamiento, autenticación de tokens, rate limiting, transformación y catálogo de servicios. Punto de entrada único a los módulos.
- Capa de Lógica de Negocio:
  - Módulos principales implementados como servicios Laravel 11 con validaciones, reglas de negocio, colas y exportes.
- Capa de Servicios Transversales:
  - sci-auth (SSO y MFA), sci-rbac (RBAC), sci-audit (auditoría), sci-indicators (KPIs).
- Capa de Persistencia:
  - MySQL 8+ (principal), Redis (caché distribuido y sesiones). Esquema normalizado con índices y restricciones.
- Capa de Infraestructura:
  - Contenedores Docker en Kubernetes, CI/CD (GitLab CI o GitHub Actions), monitoreo Prometheus/Grafana, logs centralizados ELK.

---

## 3. Módulos del Sistema

### 3.1 Inscripción y Miembros
Gestiona el ciclo de vida de los miembros de JAC/JAL, consentimiento y validación de identidad.
- Responsabilidades:
  - Inscripción con consentimiento de datos
  - Validación de identidad con servicio externo (RNEC/RENIEC u homólogo)
  - Prevención de afiliación duplicada por documento + Junta
  - Emisión/gestión de credencial digital con QR (ciclo ACTIVA, SUSPENDIDA, REVOCADA)
  - Exportes y reportes de membresía
- Endpoints principales:
  - POST /api/miembros
  - GET /api/miembros/{id}
  - PUT /api/miembros/{id}
  - GET /api/miembros?filtros
  - POST /api/miembros/{id}/validar-identidad
  - POST /api/credenciales/{miembroId}/emitir
  - PUT /api/credenciales/{id}/estado

### 3.2 Gestión de Juntas (JAC/JAL)
Administra juntas, estatutos y su estado operativo.
- Responsabilidades:
  - CRUD de Juntas (tipo, territorio)
  - Carga y versión de estatutos
  - Listados y filtros por tipo/territorio/estado
- Endpoints:
  - POST /api/juntas
  - GET /api/juntas/{id}
  - PUT /api/juntas/{id}
  - GET /api/juntas?filtros
  - POST /api/juntas/{id}/estatutos

### 3.3 Dignatarios
Gestiona cargos, vigencias y acta de posesión sin solapes.
- Responsabilidades:
  - Alta de dignatarios por cargo
  - Control de vigencias (RN-02)
  - Cambio/terminación de vigencias
  - Consulta de vigentes e históricos
- Endpoints:
  - POST /api/dignatarios
  - PUT /api/dignatarios/{id}
  - GET /api/dignatarios?juntaId&estado
  - GET /api/juntas/{id}/dignatarios/historico

### 3.4 Actas y Blockchain (opcional)
Gestión documental con hash, versionado y anclaje.
- Responsabilidades:
  - Alta de actas PDF con metadatos y hash
  - Versionado automático y auditoría
  - Anclaje opcional del hash en blockchain
  - Bitácora de versiones
- Endpoints:
  - POST /api/actas
  - GET /api/actas/{id}
  - GET /api/actas/{id}/versiones
  - POST /api/actas/{id}/anclar

### 3.5 Proyectos y Participación
Proyectos comunitarios y participación ciudadana.
- Responsabilidades:
  - Ficha de proyecto, presupuesto y cronograma
  - Comentarios/calificaciones con moderación (RN-06)
  - KPIs de participación y avance
- Endpoints:
  - POST /api/proyectos
  - PUT /api/proyectos/{id}
  - GET /api/proyectos?filtros
  - POST /api/proyectos/{id}/comentarios
  - GET /api/proyectos/{id}/kpis

### 3.6 Tickets/Solicitudes
Gestión de solicitudes con SLA y evidencias.
- Responsabilidades:
  - Radicación de tickets con categoría y contacto (máx. 5 evidencias)
  - Estados ABIERTO/EN_GESTION/CERRADO y escalamiento
  - Auditoría completa
- Endpoints:
  - POST /api/tickets
  - PUT /api/tickets/{id}/estado
  - POST /api/tickets/{id}/comentarios
  - GET /api/tickets?filtros

### 3.7 Agenda y Convocatorias
- Responsabilidades:
  - Creación, publicación y retiro de convocatorias
  - Notificación a miembros
- Endpoints:
  - POST /api/convocatorias
  - PUT /api/convocatorias/{id}/publicar
  - GET /api/convocatorias?filtros
  - POST /api/convocatorias/{id}/notificar

### 3.8 Votaciones Electrónicas
- Responsabilidades:
  - Configuración (pregunta, opciones, ventana)
  - Gestión de padrón
  - Apertura/cierre, voto secreto, conteo y escrutinio
  - Resultados con hash y publicación controlada (RN-09)
- Endpoints:
  - POST /api/votaciones
  - POST /api/votaciones/{id}/padron/importar
  - PUT /api/votaciones/{id}/abrir
  - PUT /api/votaciones/{id}/cerrar
  - POST /api/votaciones/{id}/votos
  - POST /api/votaciones/{id}/escrutinio
  - POST /api/votaciones/{id}/publicar

### 3.9 PAE (opcional v1.1)
- Responsabilidades:
  - Validación de beneficiarios en fuentes externas
  - Registro de entregas con evidencia
  - Beneficiario único por programa/periodo (RN-10)
- Endpoints:
  - POST /api/pae/validaciones
  - POST /api/pae/entregas
  - GET /api/pae/beneficiarios?filtros

### 3.10 Dashboard y Reportes
- Responsabilidades:
  - KPIs operativos y de participación
  - Exportes CSV/XLSX/PDF con hash y timestamp (RN-08)
  - Programación de reportes
- Endpoints:
  - GET /api/dashboard
  - POST /api/reportes/exportar
  - POST /api/reportes/programar

### 3.11 Alertas Operativas
- Responsabilidades:
  - Duplicidad de voto, plazos vencidos, fallas de integración
  - Gestión del ciclo de vida de alertas
- Endpoints:
  - GET /api/alertas
  - POST /api/alertas
  - PUT /api/alertas/{id}/estado
  - GET /api/alertas/estadisticas

### 3.12 Auditoría Inmutable
- Responsabilidades:
  - Registro de eventos críticos (inscripción, voto, acta, dignatarios, tickets)
  - Consulta, estadísticas y export CSV
- Endpoints:
  - GET /api/auditoria
  - GET /api/auditoria/stats
  - GET /api/auditoria/export/csv
  - GET /api/auditoria/corr/{correlationId}

### 3.13 Interoperabilidad (APIs/Webhooks)
- Responsabilidades:
  - Publicación OpenAPI
  - Webhooks HMAC con reintentos
  - Registro de intercambios
- Endpoints:
  - GET /api/openapi.json
  - POST /api/webhooks/suscriptores
  - GET /api/intercambios?filtros

### 3.14 Búsquedas y Paginación
- Responsabilidades:
  - Parámetros page, per_page, sort, search estandarizados
  - Respuestas con meta/links

### 3.15 Administración de Usuarios y Roles
- Responsabilidades:
  - CRUD de usuarios
  - Asignación de roles y permisos (RBAC)
- Endpoints:
  - POST /api/usuarios
  - PUT /api/usuarios/{id}
  - GET /api/usuarios?filtros
  - POST /api/roles/{id}/permisos

### 3.16 Perfil y Preferencias
- Endpoints:
  - GET /api/perfil
  - PUT /api/perfil
  - PUT /api/perfil/password
  - POST /api/perfil/avatar

---

## 4. Patrones Arquitectónicos Aplicados
- Microservicios
  - Servicios por dominio: miembros, juntas, dignatarios, actas, proyectos, tickets, convocatorias, votaciones, PAE, reportes, alertas, auditoría, interoperabilidad.
- API Gateway
  - sci-gateway como punto de entrada: autenticación, rate limiting, rutas y versionado.
- Repository Pattern
  - Abstracción de acceso a datos; facilita pruebas y cambio de persistencia.
- Service Layer
  - Reglas de negocio encapsuladas; controladores delgados.
- Observer Pattern (Eventos)
  - Publicación de eventos para auditoría, notificaciones y webhooks.
- Circuit Breaker
  - Resiliencia ante fallos en identidad externa y blockchain; timeouts y reintentos.
- Paginación/Filtros Estándar
  - Convenciones homogéneas en endpoints de listados.

---

## 5. Modelo de Datos

### 5.1 Principios de Diseño
- Normalización hasta 3FN; restricciones de integridad referencial
- UUIDs como claves primarias
- Índices en campos de búsqueda (documento, junta, cargo)
- Campos de auditoría (created_at, updated_at, deleted_at)
- Soft deletes cuando aplique
- Particionamiento/archivado para auditoría de alto volumen

### 5.2 Entidades Principales
- Usuario, Rol, Permiso
- Junta, JuntaTipo, Estatuto
- Miembro, Credencial
- Dignatario, Cargo, Vigencia
- Acta, ActaVersion, HashBlockchain
- Proyecto, ComentarioProyecto, Calificacion
- Ticket, EvidenciaTicket, SLA
- Convocatoria
- Votacion, OpcionVoto, PadronVotacion, Voto, ResultadoVotacion
- BeneficiarioPAE, ValidacionPAE, EntregaPAE
- Alerta
- Auditoria
- SuscriptorWebhook, EntregaWebhook

Ver diagramas UML (sección 11 y archivos en carpeta uml/) para atributos y relaciones.

---

## 6. Integración con el Sistema Central de Interoperabilidad (SCI)

### 6.1 Componentes del SCI Utilizados
- sci-auth:
  - SSO con OAuth 2.0 / OpenID Connect; MFA para roles críticos.
  - Tokens JWT RS256; renovación/expiración gestionada.
- sci-rbac:
  - Roles y permisos centralizados; sincronización con claims/Spatie.
- sci-audit:
  - Recepción y consulta de eventos de auditoría; correlationId y traceId.
- sci-gateway:
  - Enrutamiento, autenticación perimetral, rate limiting, WAF, versionado.
- sci-indicators:
  - Publicación de KPIs (membresía, participación, SLA, proyectos).

---

## 7. Consideraciones de Seguridad

### 7.1 Autenticación y Autorización
- SSO (SCI-Auth), tokens JWT RS256, expiración 8h
- MFA obligatorio para administradores y operadores críticos
- RBAC con permisos granulares (can:*)

### 7.2 Protección de Datos
- Cifrado AES-256 en reposo; TLS 1.3 en tránsito
- Enmascaramiento/anonimización de PII en logs/exportes
- Políticas de retención y minimización de datos

### 7.3 Prevención de Vulnerabilidades
- Validación estricta de inputs; protección CSRF donde aplique
- Prepared statements/ORM; headers CSP/HSTS
- Rate limiting y WAF
- Auditorías automáticas de dependencias y SAST

### 7.4 Auditoría y Trazabilidad
- Eventos críticos con timestamp, actor, acción, recurso, estado
- traceId y correlationId propagados desde gateway

### 7.5 Cumplimiento Normativo
- ISO 27001, GDPR/Ley 1581, OWASP Top 10, WCAG 2.1 AA

---

## 8. Escalabilidad y Rendimiento

### 8.1 Estrategias de Escalabilidad
- Horizontal: instancias stateless tras gateway; sesiones en Redis; HPA en Kubernetes
- Vertical: MySQL optimizado; réplicas de lectura para consultas intensivas

### 8.2 Optimización de Rendimiento
- Caché Redis para catálogos y listados de alto uso
- Eager loading para evitar N+1; índices compuestos
- Compresión HTTP y CDN para assets
- Colas para exportes, webhooks y anclajes

### 8.3 Métricas de Rendimiento (SLA)
- Uptime ≥ 99.9%
- Latencia p95 APIs < 2 s; p99 < 5 s
- Throughput integrado ≥ 100 rps
- Tiempo de dashboard < 3 s

---

## 9. Estrategia de Despliegue y DevOps

### 9.1 Contenedorización
- Imágenes multi-stage; non-root; health checks
- Variables de entorno seguras

### 9.2 Orquestación con Kubernetes
- Deployments (rolling update)
- Services e Ingress TLS
- ConfigMaps/Secrets
- HPA y Volúmenes Persistentes (documentos/actas)

### 9.3 Pipeline CI/CD
- Build: Composer/npm, build de imagen
- Test: PHPUnit, integración, PHPStan, cobertura ≥ 80%
- Security: Snyk/Dependabot, SAST
- Deploy: staging automático + smoke tests; prod con aprobación; rollback automático

### 9.4 Ambientes
- Desarrollo (Docker Compose), Staging (réplica) y Producción (HA)

---

## 10. Monitoreo y Observabilidad

### 10.1 Métricas
- RPS, latencias (p50/p95/p99), error rate, disponibilidad, CPU/memoria/IO
- DB: conexiones, queries lentas
- Negocio: miembros activos, votos emitidos, tickets SLA, proyectos en curso

### 10.2 Logs
- JSON estructurado; niveles; exclusión de PII
- Centralización ELK; dashboards de Kibana; retención 30/180 días (hot/cold)

### 10.3 Tracing
- OpenTelemetry + Jaeger; spans por operación; análisis de cuellos

### 10.4 Alertas
- p95 > 2 s, error rate > 5%, disponibilidad < 99.9%
- Recursos (CPU > 80%, memoria > 85%, disco > 85%)
- Integraciones: identidad, blockchain, webhooks

---

## 11. Diagramas UML
Los diagramas se entregan como archivos Mermaid (.md) para previsualización en GitHub y exportación a PNG.

### 11.1 Casos de Uso
- uml/UC_inscripcion_miembro.md
- uml/UC_gestion_junta_dignatarios.md
- uml/UC_votacion_electronica.md
- uml/UC_actas_blockchain.md
- uml/UC_tickets_convocatorias.md
- uml/UC_dashboard_reportes.md

### 11.2 Diagrama de Clases
- uml/CD_principal_jal_jac.md

### 11.3 Diagramas de Secuencia
- uml/SD_sso_token_jal_jac.md
- uml/SD_inscripcion_validacion_credencial.md
- uml/SD_votacion_end_to_end.md
- uml/SD_acta_versionado_anclaje.md
- uml/SD_ticket_ciclo_vida.md
- uml/SD_webhook_entrega_hmac.md

---

## 12. Glosario de Términos
- API Gateway: Punto de entrada único que gestiona routing, autenticación, rate limiting
- BPMN: Notación para modelado de procesos
- CI/CD: Integración y despliegue continuos
- CRUD: Create, Read, Update, Delete
- JWT: JSON Web Token firmado (RS256)
- Kubernetes: Orquestador de contenedores
- MFA: Autenticación multifactor
- Microservicio: Servicio independiente por dominio
- OpenID Connect / OAuth 2.0: Estándares de identidad/autorización
- PII: Información de identificación personal
- RBAC: Control de acceso basado en roles
- Redis: Caché distribuido
- SSO: Inicio de sesión único
- traceId/correlationId: Identificadores de trazabilidad distribuida

---

## 13. Conclusiones
La arquitectura propuesta para la Gestión de JAL/JAC habilita:
- Escalabilidad horizontal por dominios (miembros, juntas, dignatarios, actas, votaciones, etc.)
- Interoperabilidad plena con el SCI
- Seguridad robusta (SSO/MFA, RBAC, cifrado, auditoría)
- Mantenibilidad mediante patrones consolidados (Service Layer, Repository, Eventos)
- Observabilidad avanzada (métricas, logs, tracing)
- Cumplimiento normativo (ISO 27001, Habeas Data, OWASP Top 10, WCAG 2.1)
- Resiliencia y alta disponibilidad con Kubernetes y CI/CD

La implementación de esta arquitectura permitirá gestionar de forma eficiente, transparente y auditable los procesos de las Juntas, fortaleciendo la participación ciudadana y la gobernanza local.

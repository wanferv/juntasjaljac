# HISTORIAS DE USUARIO  
## Aplicación de Gestión de JAL y JAC

Versión 1.0  
Noviembre 2025  

Ecosistema Digital Distrital  
Santiago de Cali  

---

## 1. Introducción

### 1.1 Propósito del Documento
Este documento compila las Historias de Usuario para la aplicación de Gestión de JAL y JAC. Cada historia describe una funcionalidad desde la perspectiva del usuario final, con criterios de aceptación verificables que orientan el desarrollo, las pruebas y la validación por parte de los stakeholders. El alcance se alinea con los requerimientos funcionales (FR), reglas de negocio (RN) y no funcionales (NFR) definidos para el sistema.

### 1.2 Estructura de las Historias
Cada historia incluye:
- ID único (HU-JJ-###)
- Título
- Narrativa (“Como [rol], quiero [acción], para [beneficio]”)
- Criterios de Aceptación (lista verificable)
- Prioridad (CRÍTICA / ALTA / MEDIA / BAJA)
- Estimación (Story Points, SP)
- Dependencias (otras HU o componentes externos)

### 1.3 Roles de Usuario
| Rol | Descripción |
|-----|-------------|
| Administrador del Módulo | Parametriza el sistema, gestiona permisos y publicación. |
| Gestor de Junta | Gestiona Juntas, Dignatarios, Actas, Proyectos y Convocatorias. |
| Secretario de Junta | Carga actas y apoya procesos de convocatorias. |
| Operador de Mesa | Operación de votaciones (apertura/cierre, escrutinio). |
| Auditor | Consulta auditoría, verifica integridad y cumplimiento. |
| Miembro (Ciudadano) | Se inscribe, participa, recibe credencial y vota. |
| Analista | Consulta KPIs y genera reportes. |
| Servicio de Integración | Interopera con APIs, webhooks y servicios externos. |
| Sistema | Actor implícito de tareas automáticas (alertas, validaciones, anclajes). |

---

## 2. Épica 1: Inscripción y Validación de Miembros (FR-01, FR-02, RN-01)

### HU-JJ-001: Registrar Miembro con Consentimiento
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-001 |
| Narrativa | _Como Ciudadano, quiero inscribirme como miembro de una Junta, para participar formalmente._ |
| Criterios de Aceptación | ✓ Captura datos personales mínimos y Junta objetivo<br>✓ Registra consentimiento expreso (marca + timestamp + IP/huella)<br>✓ Valida duplicidad por documento + Junta (RN-01)<br>✓ Estado inicial PENDIENTE_VALIDACION |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-180 (SSO) |

### HU-JJ-002: Validar Identidad con Servicio Externo
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-002 |
| Narrativa | _Como Gestor de Junta, quiero validar la identidad de un miembro con RNEC/RENIEC u homólogo, para garantizar legitimidad._ |
| Criterios de Aceptación | ✓ Envío a servicio externo con trazabilidad (requestId)<br>✓ Resultado: VÁLIDO/INVÁLIDO con evidencia (hash/ticket)<br>✓ Actualiza estado a VALIDADO o RECHAZADO<br>✓ Auditoría de la validación |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-001, Servicio Externo Identidad |

### HU-JJ-003: Consultar Estado de Inscripción
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-003 |
| Narrativa | _Como Ciudadano, quiero consultar el estado de mi inscripción, para conocer el avance del trámite._ |
| Criterios de Aceptación | ✓ Búsqueda segura por documento + token de seguimiento<br>✓ Muestra PENDIENTE/VALIDADO/RECHAZADO y observaciones |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-001, HU-JJ-002 |

### HU-JJ-004: Evitar Afiliación Duplicada a la Misma Junta
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-004 |
| Narrativa | _Como Sistema, quiero impedir la afiliación duplicada por documento a la misma Junta, para cumplir RN-01._ |
| Criterios de Aceptación | ✓ Regla a nivel de dominio + índice único<br>✓ Respuesta 409 con mensaje claro |
| Prioridad | **CRÍTICA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-001 |

### HU-JJ-005: Actualizar Datos y Estado del Miembro
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-005 |
| Narrativa | _Como Gestor de Junta, quiero actualizar datos/estado del miembro, para mantener información vigente._ |
| Criterios de Aceptación | ✓ Edición con auditoría<br>✓ Estados válidos: ACTIVO/INACTIVO/RECHAZADO |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-001 |

### HU-JJ-006: Registrar/Revocar Consentimiento
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-006 |
| Narrativa | _Como Ciudadano, quiero revocar mi consentimiento de datos, para ejercer mis derechos (Habeas Data)._ |
| Criterios de Aceptación | ✓ Registro de revocatoria con alcance y fecha<br>✓ Da de baja opcional o anonimiza según política |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-001 |

---

## 3. Épica 2: Credencial Digital con QR (FR-03)

### HU-JJ-010: Emitir Credencial Digital
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-010 |
| Narrativa | _Como Gestor de Junta, quiero emitir una credencial con QR a un miembro validado, para acreditarlo._ |
| Criterios de Aceptación | ✓ Solo para VALIDADO<br>✓ Genera QR y metadatos (emitida_en, vigencia)<br>✓ Estado inicial ACTIVA |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-002 |

### HU-JJ-011: Suspender/Revocar Credencial
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-011 |
| Narrativa | _Como Gestor de Junta, quiero suspender o revocar credenciales, para controlar su uso._ |
| Criterios de Aceptación | ✓ Cambios de estado: SUSPENDIDA/REVOCADA<br>✓ Auditoría y motivo |
| Prioridad | **ALTA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-010 |

### HU-JJ-012: Verificar Credencial por QR
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-012 |
| Narrativa | _Como Operador, quiero verificar una credencial escaneando el QR, para validar pertenencia._ |
| Criterios de Aceptación | ✓ Lectura QR → estado ACTIVA/SUSPENDIDA/REVOCADA<br>✓ Respuesta inmediata con color/sonido |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-010 |

### HU-JJ-013: Reemitir Credencial
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-013 |
| Narrativa | _Como Miembro, quiero reemitir mi credencial en caso de pérdida, para volver a presentarla._ |
| Criterios de Aceptación | ✓ Validación de identidad/posesión<br>✓ Regenera QR e invalida anterior |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-010 |

---

## 4. Épica 3: Gestión de Juntas (FR-04)

### HU-JJ-020: Crear/Editar Junta
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-020 |
| Narrativa | _Como Administrador, quiero crear y editar Juntas (JAC/JAL), para gestionar el padrón._ |
| Criterios de Aceptación | ✓ Tipo, nombre, territorio, estado<br>✓ Validaciones de integridad |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-021: Cargar/Actualizar Estatutos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-021 |
| Narrativa | _Como Gestor de Junta, quiero cargar estatutos PDF, para mantener la normativa vigente._ |
| Criterios de Aceptación | ✓ PDF con metadatos<br>✓ Ver/descargar |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-020 |

### HU-JJ-022: Listar y Filtrar Juntas
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-022 |
| Narrativa | _Como Administrador, quiero listar y filtrar Juntas por tipo/territorio/estado, para gestión._ |
| Criterios de Aceptación | ✓ Filtros, paginación y sort estándar |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-020 |

---

## 5. Épica 4: Dignatarios (FR-05, RN-02)

### HU-JJ-030: Registrar Alta de Dignatario
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-030 |
| Narrativa | _Como Gestor de Junta, quiero registrar un dignatario con su cargo y acta de posesión, para formalizar su rol._ |
| Criterios de Aceptación | ✓ Cargo, vigenciaInicio/Fin, acta asociada<br>✓ Estado VIGENTE si en rango |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-020, HU-JJ-040 |

### HU-JJ-031: Validar No Solape de Vigencias
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-031 |
| Narrativa | _Como Sistema, quiero impedir vigencias solapadas para mismo cargo/Junta, para cumplir RN-02._ |
| Criterios de Aceptación | ✓ Regla + constraint<br>✓ Mensaje 422 con detalle |
| Prioridad | **CRÍTICA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-030 |

### HU-JJ-032: Cambiar o Terminar Vigencia
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-032 |
| Narrativa | _Como Gestor de Junta, quiero cambiar/terminar la vigencia de un dignatario, para reflejar la realidad._ |
| Criterios de Aceptación | ✓ Validaciones RN-02<br>✓ Auditoría |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-030, HU-JJ-031 |

### HU-JJ-033: Listar Dignatarios Vigentes e Históricos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-033 |
| Narrativa | _Como Gestor, quiero ver dignatarios vigentes e históricos de una Junta, para control institucional._ |
| Criterios de Aceptación | ✓ Filtros por rango, cargo, estado |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-030 |

---

## 6. Épica 5: Actas y Blockchain (FR-06, FR-07, RN-05)

### HU-JJ-040: Subir Acta con Hash
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-040 |
| Narrativa | _Como Secretario, quiero subir actas PDF con hash y metadatos, para resguardar su integridad._ |
| Criterios de Aceptación | ✓ Cálculo/validación SHA-256<br>✓ Guarda fecha, Junta, tema<br>✓ Auditoría |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-020 |

### HU-JJ-041: Versionar Acta ante Cambios
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-041 |
| Narrativa | _Como Sistema, quiero crear nueva versión del acta cuando cambie el archivo, para cumplir RN-05._ |
| Criterios de Aceptación | ✓ Incrementa versión y nuevo hash<br>✓ Traza versiones |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-040 |

### HU-JJ-042: Descargar/Visualizar Acta
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-042 |
| Narrativa | _Como Gestor, quiero descargar/visualizar actas con su hash, para consulta y verificación._ |
| Criterios de Aceptación | ✓ Visualización segura<br>✓ Descarga con metadatos |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-040 |

### HU-JJ-043: Anclar Hash en Blockchain (Opcional)
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-043 |
| Narrativa | _Como Administrador, quiero anclar el hash de un acta en blockchain, para mayor auditabilidad._ |
| Criterios de Aceptación | ✓ Guarda tx_id, red y timestamp<br>✓ Manejo de reintentos |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-040, Servicio Blockchain |

### HU-JJ-044: Bitácora de Versiones de Acta
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-044 |
| Narrativa | _Como Auditor, quiero ver la bitácora de versiones de un acta, para verificar su historia._ |
| Criterios de Aceptación | ✓ Lista versiones con hash, autor, fecha |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-040 |

---

## 7. Épica 6: Proyectos y Participación (FR-08, FR-09, RN-06)

### HU-JJ-050: Crear Proyecto Comunitario
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-050 |
| Narrativa | _Como Gestor, quiero crear un proyecto con ficha, presupuesto y cronograma, para su gestión._ |
| Criterios de Aceptación | ✓ Estados: PROPUESTO/EN_CURSO/FINALIZADO<br>✓ Validaciones de fechas |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-020 |

### HU-JJ-051: Actualizar Avance y Cronograma
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-051 |
| Narrativa | _Como Gestor, quiero actualizar el avance porcentual y cronograma, para seguimiento._ |
| Criterios de Aceptación | ✓ Avance 0..100<br>✓ Historial de cambios |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-050 |

### HU-JJ-052: Comentar y Calificar Proyecto
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-052 |
| Narrativa | _Como Ciudadano, quiero comentar y calificar un proyecto, para aportar retroalimentación._ |
| Criterios de Aceptación | ✓ Comentario + calificación 1..5<br>✓ Registro de autor (anon. opcional) |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-050 |

### HU-JJ-053: Moderar Comentarios
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-053 |
| Narrativa | _Como Gestor, quiero moderar comentarios ofensivos, para cumplir RN-06._ |
| Criterios de Aceptación | ✓ Oculta/etiqueta contenido ofensivo<br>✓ Motivo de moderación |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-052 |

### HU-JJ-054: KPIs de Proyectos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-054 |
| Narrativa | _Como Analista, quiero ver KPIs de proyectos (avance promedio, NPS, participación), para gestión._ |
| Criterios de Aceptación | ✓ Gráficas + export |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-050..053 |

---

## 8. Épica 7: Tickets/Solicitudes (FR-10, RN-07)

### HU-JJ-060: Crear Ticket con Evidencias
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-060 |
| Narrativa | _Como Ciudadano, quiero radicar un ticket con categoría y contacto, para atención formal._ |
| Criterios de Aceptación | ✓ Categoría y contacto obligatorios<br>✓ Hasta 5 evidencias (formatos permitidos)<br>✓ Código de radicado |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-061: Gestionar Estados y SLA
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-061 |
| Narrativa | _Como Operador, quiero cambiar estados del ticket y cumplir SLA, para atención oportuna._ |
| Criterios de Aceptación | ✓ Estados: ABIERTO/EN_GESTION/CERRADO<br>✓ Control de tiempos y notificaciones |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-060 |

### HU-JJ-062: Comentarios Internos y Públicos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-062 |
| Narrativa | _Como Operador, quiero añadir comentarios internos/públicos al ticket, para trazabilidad._ |
| Criterios de Aceptación | ✓ Marca visibilidad<br>✓ Auditoría |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-060 |

### HU-JJ-063: Escalar Ticket
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-063 |
| Narrativa | _Como Operador, quiero escalar tickets críticos, para resolución rápida._ |
| Criterios de Aceptación | ✓ Reasignación y nivel de severidad<br>✓ Notificación inmediata |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-061 |

### HU-JJ-064: Cerrar Ticket con Resolución
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-064 |
| Narrativa | _Como Operador, quiero cerrar el ticket con resolución documentada, para concluir el caso._ |
| Criterios de Aceptación | ✓ Texto de resolución obligatorio<br>✓ Encuesta de satisfacción opcional |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-061 |

---

## 9. Épica 8: Agenda y Convocatorias (FR-11)

### HU-JJ-070: Crear Convocatoria
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-070 |
| Narrativa | _Como Secretario, quiero crear convocatorias con asunto, inicio y fin, para citar a miembros._ |
| Criterios de Aceptación | ✓ Validación de fechas<br>✓ Adjuntos opcionales |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-071: Publicar/Retirar Convocatoria
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-071 |
| Narrativa | _Como Gestor, quiero publicar o retirar una convocatoria, para control de agenda._ |
| Criterios de Aceptación | ✓ Estados BORRADOR/PUBLICADA/RETIRADA<br>✓ Notificación a miembros |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-070 |

### HU-JJ-072: Notificar a Miembros
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-072 |
| Narrativa | _Como Sistema, quiero notificar a los miembros sobre una convocatoria, para asegurar asistencia._ |
| Criterios de Aceptación | ✓ Correo/notificación y registro de entrega<br>✓ Reintentos |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-071 |

---

## 10. Épica 9: Votaciones Electrónicas (FR-12, RN-03, RN-04)

### HU-JJ-080: Configurar Votación
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-080 |
| Narrativa | _Como Gestor, quiero configurar una votación (pregunta, opciones, ventana), para someter a decisión._ |
| Criterios de Aceptación | ✓ Padrón definido (lista de miembros)<br>✓ Ventana inicio/fin<br>✓ Estado PROGRAMADA |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-020, HU-JJ-001..002 |

### HU-JJ-081: Gestionar Padrón
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-081 |
| Narrativa | _Como Gestor, quiero cargar/editar el padrón de una votación, para controlar elegibilidad._ |
| Criterios de Aceptación | ✓ Import CSV validado<br>✓ Solo miembros ACTIVO/VALIDADO |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-080 |

### HU-JJ-082: Abrir/Cerrar Votación
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-082 |
| Narrativa | _Como Operador de Mesa, quiero abrir y cerrar la votación, para controlar el proceso._ |
| Criterios de Aceptación | ✓ Cambios de estado EN_CURSO/CERRADA<br>✓ Registro de timestamps |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-080 |

### HU-JJ-083: Emitir Voto Secreto
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-083 |
| Narrativa | _Como Miembro, quiero emitir mi voto de forma secreta, para ejercer mi derecho._ |
| Criterios de Aceptación | ✓ Un voto por miembro (RN-03)<br>✓ Dentro de ventana<br>✓ Registro no reversible (RN-04) |
| Prioridad | **CRÍTICA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-082, HU-JJ-081 |

### HU-JJ-084: Detectar Duplicidad de Voto
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-084 |
| Narrativa | _Como Sistema, quiero detectar intentos de voto duplicado, para proteger la integridad._ |
| Criterios de Aceptación | ✓ Bloqueo transaccional<br>✓ Alerta operativa |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-083 |

### HU-JJ-085: Conteo y Escrutinio
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-085 |
| Narrativa | _Como Operador de Mesa, quiero ejecutar el conteo y escrutinio, para obtener resultados._ |
| Criterios de Aceptación | ✓ Acta de escrutinio con totales por opción<br>✓ Hash de resultados |
| Prioridad | **ALTA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-082, HU-JJ-083 |

---

## 11. Épica 10: Resultados de Votación (FR-13, RN-09)

### HU-JJ-090: Publicar Resultados (Solo si CERRADA)
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-090 |
| Narrativa | _Como Gestor, quiero publicar resultados solo cuando la votación esté CERRADA, para cumplir RN-09._ |
| Criterios de Aceptación | ✓ Verificación de estado CERRADA<br>✓ Publicación con firma responsable |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-085 |

### HU-JJ-091: Generar y Guardar Hash de Resultados
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-091 |
| Narrativa | _Como Sistema, quiero generar hash de resultados y guardarlo, para preservar integridad._ |
| Criterios de Aceptación | ✓ SHA-256 persistido y visible |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-085 |

### HU-JJ-092: Anclar Resultados en Blockchain (Opcional)
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-092 |
| Narrativa | _Como Administrador, quiero anclar los resultados en blockchain, para mayor transparencia._ |
| Criterios de Aceptación | ✓ tx_id, red y timestamp<br>✓ Reintentos y auditoría |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-091, Servicio Blockchain |

---

## 12. Épica 11: PAE (Opcional v1.1) (FR-14, RN-10)

### HU-JJ-100: Validar Beneficiario PAE con Fuentes Externas
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-100 |
| Narrativa | _Como Operador PAE, quiero validar beneficiarios con fuentes externas, para asegurar elegibilidad._ |
| Criterios de Aceptación | ✓ Respuesta de validación registrada (ticket/evidencia)<br>✓ Auditoría |
| Prioridad | **MEDIA** |
| Estimación | 8 SP |
| Dependencias | Servicio Externo, HU-JJ-180 |

### HU-JJ-101: Registrar Entrega con Evidencia
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-101 |
| Narrativa | _Como Operador PAE, quiero registrar la entrega con evidencia, para trazabilidad._ |
| Criterios de Aceptación | ✓ Foto/documento de entrega<br>✓ Timestamp y responsable |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-100 |

### HU-JJ-102: Control de Beneficiario Único por Programa/Periodo
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-102 |
| Narrativa | _Como Sistema, quiero evitar beneficiario duplicado por programa/periodo, para cumplir RN-10._ |
| Criterios de Aceptación | ✓ Regla de unicidad + error claro |
| Prioridad | **ALTA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-100 |

---

## 13. Épica 12: Dashboards y Reportes (FR-15, RN-08)

### HU-JJ-110: Dashboard de KPIs
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-110 |
| Narrativa | _Como Analista, quiero ver KPIs operativos y de participación, para seguimiento._ |
| Criterios de Aceptación | ✓ Indicadores: membresía, votación, tickets, proyectos<br>✓ Filtros por Junta/periodo |
| Prioridad | **MEDIA** |
| Estimación | 8 SP |
| Dependencias | HU-JJ-050..085, HU-JJ-060..064 |

### HU-JJ-111: Exportes CSV/XLSX/PDF con Hash
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-111 |
| Narrativa | _Como Analista, quiero exportar reportes con hash y timestamp, para integridad (RN-08)._ |
| Criterios de Aceptación | ✓ Genera archivos con metadatos (hash, fecha)<br>✓ Auditoría de export |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-110 |

### HU-JJ-112: Programar Reportes
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-112 |
| Narrativa | _Como Analista, quiero programar reportes automáticos, para distribución periódica._ |
| Criterios de Aceptación | ✓ Cron configurable<br>✓ Entrega y registro de envío |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-111 |

---

## 14. Épica 13: Alertas Operativas (FR-16)

### HU-JJ-120: Alerta por Duplicidad de Voto
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-120 |
| Narrativa | _Como Sistema, quiero generar alerta por intento de voto duplicado, para mitigar fraude._ |
| Criterios de Aceptación | ✓ Disparo en tiempo real<br>✓ Notificación a Operador |
| Prioridad | **ALTA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-084 |

### HU-JJ-121: Alerta por Plazo Vencido
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-121 |
| Narrativa | _Como Sistema, quiero alertar cuando una votación/convocatoria exceda su plazo, para acciones correctivas._ |
| Criterios de Aceptación | ✓ Regla de plazo<br>✓ Notificación y registro |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-082, HU-JJ-071 |

### HU-JJ-122: Alerta por Falla de Integración
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-122 |
| Narrativa | _Como Sistema, quiero alertar ante fallas de identidad/blockchain, para visibilidad operativa._ |
| Criterios de Aceptación | ✓ Retries y circuit breaker<br>✓ Evento de alerta con detalle técnico |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-002, HU-JJ-043, HU-JJ-092 |

### HU-JJ-123: Cerrar Alerta
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-123 |
| Narrativa | _Como Operador, quiero cerrar una alerta con comentario, para concluir su tratamiento._ |
| Criterios de Aceptación | ✓ Estados ABIERTA→EN_TRATAMIENTO→CERRADA<br>✓ Nota obligatoria al cierre |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-120..122 |

---

## 15. Épica 14: Auditoría Inmutable (FR-17)

### HU-JJ-130: Registrar Eventos Críticos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-130 |
| Narrativa | _Como Sistema, quiero registrar eventos críticos (voto emitido, acta subida, alta dignatario), para trazabilidad._ |
| Criterios de Aceptación | ✓ Estructura con traceId/correlationId<br>✓ Retención y consulta |
| Prioridad | **CRÍTICA** |
| Estimación | 5 SP |
| Dependencias | Global |

### HU-JJ-131: Consultar Auditoría con Filtros
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-131 |
| Narrativa | _Como Auditor, quiero filtrar auditoría por tipo/entidad/usuario/correlación, para análisis._ |
| Criterios de Aceptación | ✓ Paginación<br>✓ p95 < 1200 ms |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-130 |

### HU-JJ-132: Exportar Auditoría CSV
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-132 |
| Narrativa | _Como Auditor, quiero exportar auditoría a CSV, para evidencia forense._ |
| Criterios de Aceptación | ✓ Filtros aplicados<br>✓ Hash/timestamp |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-131 |

---

## 16. Épica 15: Interoperabilidad (FR-18)

### HU-JJ-140: Publicar OpenAPI
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-140 |
| Narrativa | _Como Administrador, quiero publicar la especificación OpenAPI 3, para facilitar integraciones._ |
| Criterios de Aceptación | ✓ /api/openapi.json|yaml y Swagger UI |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-141: Configurar Webhooks con HMAC
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-141 |
| Narrativa | _Como Administrador, quiero configurar webhooks con firma HMAC, para notificar eventos._ |
| Criterios de Aceptación | ✓ Secreto por suscriptor<br>✓ Encabezado X-Webhook-Signature |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-140 |

### HU-JJ-142: Entregar Webhooks con Reintentos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-142 |
| Narrativa | _Como Sistema, quiero entregar webhooks con reintentos exponenciales, para garantizar notificación._ |
| Criterios de Aceptación | ✓ Backoff 24h<br>✓ Registro de entregas y estados |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-141 |

---

## 17. Épica 16: Búsquedas y Paginación (FR-19)

### HU-JJ-150: Listados con Filtros y Paginación Estándar
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-150 |
| Narrativa | _Como Usuario, quiero filtrar y paginar listados de entidades, para encontrar información rápidamente._ |
| Criterios de Aceptación | ✓ Parámetros page, per_page, sort, search<br>✓ Respuesta con meta/links estándar |
| Prioridad | **ALTA** |
| Estimación | 3 SP |
| Dependencias | Global |

---

## 18. Épica 17: Administración de Usuarios y Roles (FR-20)

### HU-JJ-160: CRUD de Usuarios
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-160 |
| Narrativa | _Como Administrador, quiero gestionar usuarios, para administrar accesos._ |
| Criterios de Aceptación | ✓ Alta/edición/baja<br>✓ Enlace con SSO (claim/uuid) |
| Prioridad | **MEDIA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-161: Asignar Roles y Permisos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-161 |
| Narrativa | _Como Administrador, quiero asignar roles y permisos granulares, para controlar acciones._ |
| Criterios de Aceptación | ✓ Spatie can:*<br>✓ Invalidación de cache de permisos |
| Prioridad | **ALTA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-160 |

### HU-JJ-162: Auditoría de Cambios de Permisos
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-162 |
| Narrativa | _Como Auditor, quiero ver cambios de roles/permisos por usuario, para control._ |
| Criterios de Aceptación | ✓ Quién/cómo/cuándo<br>✓ Export opcional |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-161 |

---

## 19. Épica 18: Perfil y Preferencias

### HU-JJ-170: Ver/Editar Perfil
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-170 |
| Narrativa | _Como Usuario, quiero ver y actualizar mis datos de perfil, para mantenerme al día._ |
| Criterios de Aceptación | ✓ GET/PUT perfil<br>✓ Validaciones básicas |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-171: Cambiar Contraseña
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-171 |
| Narrativa | _Como Usuario, quiero cambiar mi contraseña, para reforzar seguridad._ |
| Criterios de Aceptación | ✓ Políticas de complejidad<br>✓ Confirmación segura |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-180 |

### HU-JJ-172: Actualizar Avatar
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-172 |
| Narrativa | _Como Usuario, quiero subir un avatar, para personalizar mi cuenta._ |
| Criterios de Aceptación | ✓ Tamaño/formatos permitidos<br>✓ Saneamiento de archivos |
| Prioridad | **BAJA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-180 |

---

## 20. Épica 19: Seguridad y Autenticación

### HU-JJ-180: Autenticación SSO + MFA
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-180 |
| Narrativa | _Como Usuario del sistema, quiero autenticarme con SSO y, si aplica, MFA, para acceso seguro._ |
| Criterios de Aceptación | ✓ Redirección a IdP (OIDC)<br>✓ Tokens firmados (RS256)<br>✓ MFA para roles críticos<br>✓ Auditoría de login |
| Prioridad | **CRÍTICA** |
| Estimación | 8 SP |
| Dependencias | SCI-Auth |

### HU-JJ-181: Throttling de Endpoints Sensibles
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-181 |
| Narrativa | _Como Sistema, quiero limitar la tasa en endpoints de votación y validaciones, para estabilidad._ |
| Criterios de Aceptación | ✓ Límites configurables (IP/usuario)<br>✓ 429 con Retry-After |
| Prioridad | **MEDIA** |
| Estimación | 3 SP |
| Dependencias | HU-JJ-180 |

---

## 21. Épica 20: Observabilidad y Rendimiento

### HU-JJ-190: Métricas Técnicas Prometheus
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-190 |
| Narrativa | _Como Analista, quiero exponer métricas (latencia p95, error rate, throughput), para monitoreo._ |
| Criterios de Aceptación | ✓ Endpoint /metrics seguro<br>✓ Labels por módulo |
| Prioridad | **MEDIA** |
| Estimación | 8 SP |
| Dependencias | Plataforma de monitoreo |

### HU-JJ-191: Alertas Técnicas
| Campo | Detalle |
|------|---------|
| ID | HU-JJ-191 |
| Narrativa | _Como Sistema, quiero alertar cuando la latencia/error superen umbrales, para reacción temprana._ |
| Criterios de Aceptación | ✓ Umbrales configurables<br>✓ Destinatarios definidos |
| Prioridad | **BAJA** |
| Estimación | 5 SP |
| Dependencias | HU-JJ-190 |

---

## 22. Resumen de Historias y SP

| Rango de IDs | Cantidad | SP aproximados |
|--------------|----------|----------------|
| 001–006 | 6 | 29 |
| 010–013 | 4 | 14 |
| 020–022 | 3 | 11 |
| 030–033 | 4 | 16 |
| 040–044 | 5 | 24 |
| 050–054 | 5 | 28 |
| 060–064 | 5 | 22 |
| 070–072 | 3 | 11 |
| 080–085 | 6 | 39 |
| 090–092 | 3 | 13 |
| 100–102 | 3 | 16 |
| 110–112 | 3 | 18 |
| 120–123 | 4 | 14 |
| 130–132 | 3 | 11 |
| 140–142 | 3 | 13 |
| 150 | 1 | 3 |
| 160–162 | 3 | 13 |
| 170–172 | 3 | 9 |
| 180–181 | 2 | 11 |
| 190–191 | 2 | 13 |

**Total aproximado:** 296 SP  
Nota: Historias ≥ 8 SP (p. ej., 040, 050, 080, 085, 110, 170, 180, 190) deben subdividirse en refinamiento.

---

## 23. Dependencias Cruzadas (Resumen)

| Historia | Depende de |
|---------|------------|
| HU-JJ-002 | HU-JJ-001 |
| HU-JJ-003 | HU-JJ-001, HU-JJ-002 |
| HU-JJ-004 | HU-JJ-001 |
| HU-JJ-005 | HU-JJ-001 |
| HU-JJ-010..013 | HU-JJ-002 |
| HU-JJ-020..022 | HU-JJ-180 |
| HU-JJ-030 | HU-JJ-020, HU-JJ-040 |
| HU-JJ-031 | HU-JJ-030 |
| HU-JJ-032 | HU-JJ-030, HU-JJ-031 |
| HU-JJ-033 | HU-JJ-030 |
| HU-JJ-040..044 | HU-JJ-020 |
| HU-JJ-050..054 | HU-JJ-020 |
| HU-JJ-060..064 | HU-JJ-180 |
| HU-JJ-070..072 | HU-JJ-180 |
| HU-JJ-080..085 | HU-JJ-020, HU-JJ-001..002 |
| HU-JJ-090..092 | HU-JJ-085 |
| HU-JJ-100..102 | HU-JJ-180, servicio externo |
| HU-JJ-110..112 | HU-JJ-050..085, HU-JJ-060..064 |
| HU-JJ-120..123 | HU-JJ-084, HU-JJ-082, HU-JJ-002/043/092 |
| HU-JJ-130..132 | Global (eventos), HU-JJ-131 depende de 130 |
| HU-JJ-140..142 | HU-JJ-180 (seguridad APIs) |
| HU-JJ-150 | Global |
| HU-JJ-160..162 | HU-JJ-180 |
| HU-JJ-170..172 | HU-JJ-180 |
| HU-JJ-181 | HU-JJ-180 |
| HU-JJ-191 | HU-JJ-190 |

---

## 24. Lineamientos de Refinamiento
- Dividir historias de 8–13 SP en subtareas (UI, API, dominio, pruebas, seguridad).
- Definir criterios BDD (Given/When/Then) para votación, actas, dignatarios y tickets.
- Acordar políticas de retención y anonimización para datos personales.
- Asegurar pruebas de carga específicas para HU-JJ-083/085 (votación) y HU-JJ-111/112 (exportes).
- Establecer contratos de webhooks (HU-JJ-141/142) con socios externos y ambiente de pruebas.

## 25. Glosario
| Término | Definición |
|---------|-----------|
| Padrón | Lista de miembros habilitados para votar. |
| Acta | Documento oficial PDF con hash/versionado. |
| Hash | Huella digital (SHA-256) del documento o resultado. |
| Anclaje | Registro del hash en una blockchain pública/privada. |
| RN-xx | Regla de Negocio referenciada en ERS. |
| FR-xx | Requerimiento Funcional referenciado en ERS. |
| SLA | Acuerdo de nivel de servicio para tiempos de atención. |

---

Fin del Documento – Historias de Usuario JAL/JAC v1.0
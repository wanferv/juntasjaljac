# DIAGRAMAS DE PROCESOS  
# DE NEGOCIO (BPMN)

## Aplicación de Gestión de JAL y JAC

Versión 1.0  
Noviembre 2025  
Ecosistema Digital Distrital  
Santiago de Cali

---

## 1. Introducción

### 1.1 Propósito del Documento
Este documento presenta los diagramas de procesos de negocio (Business Process Model and Notation - BPMN) de la Aplicación de Gestión de JAL y JAC. Los diagramas modelan los flujos de trabajo, actores, actividades y decisiones clave de cada módulo del sistema.

### 1.2 Notación BPMN Utilizada
Elementos principales utilizados (representados en Mermaid como equivalentes visuales):
- Eventos de Inicio (círculo): inicio del proceso
- Eventos de Fin (círculo): finalización del proceso
- Tareas/Actividades (rectángulo): acciones ejecutadas
- Compuertas de Decisión (rombo): puntos de decisión
- Flujos de Secuencia (flechas): orden de ejecución
- Carriles (Swimlanes): responsables por actividad (subgraph)
- Subprocesos: agrupaciones lógicas (subgraph anidados)

Nota: Los diagramas se proveen en formato Mermaid para previsualización en GitHub y exportación a PNG; la semántica BPMN se preserva en flujo y responsabilidades.

### 1.3 Alcance
Se documentan 9 procesos principales de JAL/JAC, incluyendo interacción con el Sistema Central de Interoperabilidad (SCI) y sistemas externos.

---

## 2. Proceso: Inscripción y Validación de Miembros
### 2.1 Descripción del Proceso
Registro de miembros con consentimiento, validación de identidad externa, prevención de afiliación duplicada y emisión de credencial digital con QR.
- Actores: Ciudadano, Gestor de Junta, Sistema, Servicio de Identidad, sci-audit
- Entradas: datos personales, Junta objetivo, consentimiento, evidencia
- Salidas: estado de inscripción, credencial QR (si procede), auditoría

### 2.2 Diagrama BPMN
- Ver archivo Mermaid: bpmn/BPMN_01_Inscripcion_Miembros.md
- Exportable (PNG): bpmn/BPMN_01_Inscripcion_Miembros.png

### 2.3 Reglas de Negocio
- Un documento no puede afiliarse dos veces a la misma Junta (RN-01).
- La emisión de credencial requiere identidad VALIDADA.
- Consentimiento expreso obligatorio con marca temporal e IP/Huella.
- Todas las acciones quedan auditadas (sci-audit).

---

## 3. Proceso: Gestión de Juntas (JAC/JAL)
### 3.1 Descripción del Proceso
Creación/edición de Juntas, carga y versionado de estatutos, listados por filtros.
- Actores: Administrador, Gestor de Junta, Sistema, sci-audit
- Entradas: tipo, territorio, estatutos
- Salidas: Junta creada/actualizada, estatutos versionados, auditoría

### 3.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_02_Gestion_Juntas.md
- PNG: bpmn/BPMN_02_Gestion_Juntas.png

### 3.3 Reglas de Negocio
- Validación de integridad de territorio/tipo.
- Estatutos en PDF con metadatos y hash.
- Auditoría en cambios críticos.

---

## 4. Proceso: Dignatarios (Altas, Vigencias y No Solapes)
### 4.1 Descripción del Proceso
Alta de dignatarios por cargo, control de vigencias, rechazo por solape, cambios y terminación.
- Actores: Gestor, Sistema, sci-audit
- Entradas: cargo, vigenciaInicio/Fin, acta de posesión
- Salidas: dignatario vigente/actualizado, errores por solape, auditoría

### 4.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_03_Dignatarios.md
- PNG: bpmn/BPMN_03_Dignatarios.png

### 4.3 Reglas de Negocio
- No se permiten vigencias solapadas para misma Junta/cargo (RN-02).

---

## 5. Proceso: Actas, Versionado y Anclaje en Blockchain
### 5.1 Descripción del Proceso
Carga de actas PDF, cálculo de hash, versionado automático y anclaje opcional en blockchain.
- Actores: Secretario, Sistema, Red Blockchain, Auditor
- Entradas: PDF, metadatos (fecha, tema, Junta)
- Salidas: acta versionada, hash, tx_id (si aplica), auditoría

### 5.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_04_Actas_Blockchain.md
- PNG: bpmn/BPMN_04_Actas_Blockchain.png

### 5.3 Reglas de Negocio
- Cambios generan nueva versión y nuevo hash (RN-05).
- Anclaje opcional con registro de transacción.

---

## 6. Proceso: Proyectos y Participación Ciudadana
### 6.1 Descripción del Proceso
Creación de proyectos, actualización de avance, comentarios/calificaciones con moderación y KPIs.
- Actores: Gestor, Ciudadano, Sistema, Moderación/Auditor
- Entradas: ficha de proyecto, comentarios
- Salidas: proyecto actualizado, comentarios moderados, KPIs y exportes

### 6.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_05_Proyectos_Participacion.md
- PNG: bpmn/BPMN_05_Proyectos_Participacion.png

### 6.3 Reglas de Negocio
- Comentarios moderables; lenguaje ofensivo oculto (RN-06).

---

## 7. Proceso: Tickets/Solicitudes con SLA
### 7.1 Descripción del Proceso
Radicación de tickets con evidencias, gestión de estados y SLA, escalamiento y cierre.
- Actores: Ciudadano, Operador, Sistema, Auditor
- Entradas: categoría, contacto, evidencias (máx. 5)
- Salidas: radicado, cambios de estado, resolución, auditoría

### 7.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_06_Tickets_SLA.md
- PNG: bpmn/BPMN_06_Tickets_SLA.png

### 7.3 Reglas de Negocio
- Máx. 5 evidencias por ticket (RN-07).
- Estados: ABIERTO, EN_GESTION, CERRADO.

---

## 8. Proceso: Convocatorias
### 8.1 Descripción del Proceso
Creación, publicación/retiro de convocatorias y notificación a miembros.
- Actores: Secretario, Sistema, Miembros
- Entradas: asunto, fecha/hora inicio-fin, adjuntos
- Salidas: convocatoria publicada/retirada, notificaciones

### 8.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_07_Convocatorias.md
- PNG: bpmn/BPMN_07_Convocatorias.png

### 8.3 Reglas de Negocio
- Notificación y evidencia de entrega a miembros (registro técnico).

---

## 9. Proceso: Votación Electrónica (End-to-End)
### 9.1 Descripción del Proceso
Configuración y padrón, apertura/cierre, voto secreto, control de duplicidad, escrutinio y publicación.
- Actores: Gestor, Operador de Mesa, Miembro, Sistema, Auditor
- Entradas: pregunta/opciones, padrón, ventana de votación
- Salidas: votos registrados, resultados con hash, publicación

### 9.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_08_Votacion_Electronica.md
- PNG: bpmn/BPMN_08_Votacion_Electronica.png

### 9.3 Reglas de Negocio
- Un voto por miembro dentro de la ventana (RN-03).
- Voto secreto no asociado a identidad operativa (RN-04).
- Publicación solo si la votación está CERRADA (RN-09).

---

## 10. Proceso: Autenticación y Control de Acceso (SSO, RBAC)
### 10.1 Descripción del Proceso
Login SSO con MFA, obtención de token, carga de permisos desde sci-rbac y auditoría de acceso.
- Actores: Usuario, sci-auth, sci-rbac, Sistema, sci-audit
- Entradas: credenciales, MFA, políticas de permisos
- Salidas: token JWT, permisos efectivos, sesión, registro de acceso

### 10.2 Diagrama BPMN
- Ver archivo: bpmn/BPMN_09_Autenticacion_SSO.md
- PNG: bpmn/BPMN_09_Autenticacion_SSO.png

### 10.3 Reglas de Negocio
- MFA obligatorio para roles críticos.
- JWT RS256 con expiración controlada.
- Auditoría completa de accesos.

---

## 11. Resumen de Procesos
Los 9 procesos documentados cubren el ciclo de gestión de JAL/JAC desde la inscripción de miembros hasta la votación y la rendición de cuentas, integrándose con los componentes del SCI para garantizar interoperabilidad, seguridad y trazabilidad.

### 11.1 Archivos de Diagramas BPMN
- bpmn/BPMN_01_Inscripcion_Miembros.md (PNG: BPMN_01_Inscripcion_Miembros.png)
- bpmn/BPMN_02_Gestion_Juntas.md (PNG: BPMN_02_Gestion_Juntas.png)
- bpmn/BPMN_03_Dignatarios.md (PNG: BPMN_03_Dignatarios.png)
- bpmn/BPMN_04_Actas_Blockchain.md (PNG: BPMN_04_Actas_Blockchain.png)
- bpmn/BPMN_05_Proyectos_Participacion.md (PNG: BPMN_05_Proyectos_Participacion.png)
- bpmn/BPMN_06_Tickets_SLA.md (PNG: BPMN_06_Tickets_SLA.png)
- bpmn/BPMN_07_Convocatorias.md (PNG: BPMN_07_Convocatorias.png)
- bpmn/BPMN_08_Votacion_Electronica.md (PNG: BPMN_08_Votacion_Electronica.png)
- bpmn/BPMN_09_Autenticacion_SSO.md (PNG: BPMN_09_Autenticacion_SSO.png)

### 11.2 Integración con SCI
Todos los procesos están diseñados para integrarse con sci-auth, sci-rbac, sci-audit, sci-gateway y sci-indicators, garantizando alineación con la gobernanza del Ecosistema Digital Distrital.

---

## 12. Exportación a PNG (Mermaid CLI opcional)
- Instalar: npm i -g @mermaid-js/mermaid-cli
- Exportar: mmdc -i bpmn/BPMN_01_Inscripcion_Miembros.md -o bpmn/BPMN_01_Inscripcion_Miembros.png
Repite para cada archivo de la carpeta bpmn/.

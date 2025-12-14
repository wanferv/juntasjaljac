|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

DEPARTAMENTO ADMINISTRATIVO DE TECNOLOGIA DE LA INFORMACIÓN Y COMUNICACIONES 

Proyecto: 

**Sistema de Información Integral para la Administración de Recursos TI** 

Santiago de Cali 2025

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

**TABLA DE CONTENIDO** 

INTRODUCCIÓN  

1. OBJETIVO  
1. ALCANCE  
1. DEFINICIONES  
1. CONTENIDO Y DESARROLLO  
1. CUMPLIMIENTO DE ESTÁNDARES Y NORMATIVA VIGENTE 6  
1. DIMENSIONAMIENTO DEL SISTEMA  
1. DESCRIPCIÓN DETALLADA DE LOS REQUERIMIENTOS FUNCIONALES Y NO FUNCIONALES DE LA SOLUCIÓN  
1. Requerimientos Funcionales 
   1. Módulo de Administración de Recursos de TI 
   1. Módulo de Registro y Caracterización de Sistemas de Información 
   1. Módulo de Proyección y Planeación de Capacidad 
   1. Módulo de Solicitud de Nuevos Recursos 
   1. Módulo de Control de Recursos y Reportes 
   1. Módulo de Administración de Usuarios y Roles  
1. Requerimientos No Funcionales 
4. USABILIDAD Y ACCESIBILIDAD  
4. AUTENTICACIÓN Y CONTROL DE ACCESO  
4. SEGURIDAD  
4. ARQUITECTURA, METODOLOGÍA, FASES Y PLATAFORMA TECNOLÓGICA  
   1. Arquitectura de software para desarrollo de sistemas de información. 
   1. Metodología y fases para la implementación de la solución.  
   1. Manuales  
   1. Plataforma de desarrollo  
4. SISTEMA CON APERTURA DE DATOS  
4. TRAZABILIDAD DE LA INFORMACIÓN Y DE LAS OPERACIONES  
4. ADMINISTRACIÓN DEL SISTEMA  
4. COMPONENTE DE INTEGRACIÓN / INTEROPERABILIDAD  
4. MIGRACIÓN DE LOS DATOS  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



13. REALIZAR EL PROCESO DE PRUEBAS Y ASEGURAMIENTO DE CALIDAD DE LA SOLUCIÓN, GARANTIZANDO UNA IMPLEMENTACIÓN DE ÓPTIMA CALIDAD Y RENDIMIENTO  
13. TRANSFERENCIA DE CONOCIMIENTO  
13. GARANTIZAR EL USO Y APROPIACIÓN DE LOS SISTEMAS  
13. INSTALAR, CONFIGURAR, AFINAR Y PONER EN OPERACIÓN LA SOLUCIÓN  
13. SOPORTE DE LA SOLUCIÓN, NIVELES DE SERVICIO Y TIEMPO DE RESPUESTA A INCIDENTES REPORTADOS  
    1. Tipo de incidentes  
    1. Tiempo de respuesta a incidentes reportados. 
    1. Mantenimiento del Sistema.  
13. PROPIEDAD INTELECTUAL Y LICENCIAMIENTO  
5. DOCUMENTOS DE REFERENCIA  
5. ANEXOS 



|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
# **INTRODUCCION** 
El  Departamento  Administrativo  de  Tecnología  de  Información  y  Comunicaciones (DATIC)  de  la  Alcaldía  de  Santiago  de  Cali  reconoce  la  criticidad  de  una  gestión eficiente  de  su  infraestructura  tecnológica,  Gestión  de  contratos  de  Infraestructura, Conceptos de Viabilidad y Sistemas de información para el óptimo funcionamiento de las operaciones municipales y la toma de decisiones estratégicas. En respuesta a esta necesidad, se ha concebido la implementación de un sistema de información integral. Este  documento  tiene  como  objetivo  definir de manera detallada los requerimientos funcionales  y  no  funcionales  que  deberá  cumplir  esta  solución  tecnológica.  Estos requerimientos servirán como guía fundamental para el desarrollo, asegurando que se alinee con las necesidades específicas del DATIC y contribuya significativamente a la mejora de la administración de sus recursos tecnológicos. 

1. **OBJETIVO** 

El  objetivo  principal  de  este  documento  es  especificar  exhaustivamente  los requerimientos  funcionales  y  no  funcionales  del  sistema  de  información  integral destinado  a  la  administración  de  la infraestructura tecnológica, gestión de contratos Infraestructura, Solicitud de concepto de viabilidad y control de sistemas de información del  Departamento  Administrativo  de  Tecnología  de  Información  y  Comunicaciones (DATIC) de la Alcaldía de Santiago de Cali. Esto incluye detallar las funcionalidades que el sistema debe ofrecer a los usuarios, así como las cualidades y restricciones que deben guiar su diseño, desarrollo e implementación, garantizando una solución robusta, eficiente, segura y adaptable a las necesidades del DATIC. 

2. **ALCANCE** 

El alcance de este documento comprende la definición detallada de los requerimientos funcionales  y  no  funcionales  para  el  sistema  de  información  integral  que  será 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

implementado  en  el  Departamento  Administrativo  de  Tecnología  de  Información  y Comunicaciones (DATIC) de la Alcaldía de Santiago de Cali 

3. **DEFINICIONES** 

Para  la  correcta  comprensión  de  este  documento,  se  presentan  las  siguientes definiciones clave: 

- **API  (Interfaz  de  Programación  de  Aplicaciones):**  Conjunto  de  reglas  y especificaciones  que  permiten  que  diferentes  aplicaciones  de  software  se comuniquen e intercambien datos entre sí. 
- **ANS (Acuerdo de Nivel de Servicio) (traducción al español de SLA):** Contrato entre  un proveedor de servicios y un cliente que define los niveles de servicio esperados. 
- **Dashboards Gerenciales:** Paneles de control visuales que presentan información clave y KPIs de manera gráfica y en tiempo real, facilitando la supervisión y la toma de decisiones. 
- **DNS (Sistema de Nombres de Dominio):** Sistema jerárquico y descentralizado que  traduce  nombres  de  dominio  legibles  por  humanos  a  direcciones  IP numéricas. 
- **Infraestructura Tecnológica:** Conjunto de hardware (servidores, dispositivos de almacenamiento, etc.), software base (sistemas operativos, bases de datos, etc.) y otros recursos tecnológicos que soportan las operaciones del DATIC. 
- **KPIs  (Indicadores  Clave  de  Rendimiento):**  Métricas  cuantificables  utilizadas para  evaluar  el  éxito  de  una  organización,  unidad  o  actividad  específica  en relación con los objetivos establecidos. 
- **Licenciamiento  de Software:** Gestión de los permisos legales para el uso de aplicaciones  y  programas  informáticos,  incluyendo  el  seguimiento  de  su  uso, vigencia y cumplimiento normativo. 
- **Plataforma Web:** Interfaz de acceso al sistema a través de navegadores web, destinada a la administración y gestión detallada de los recursos tecnológicos. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



- **Proxy:**  Servidor  que  actúa  como  intermediario  entre  los  clientes  que  buscan recursos y los servidores que los proporcionan. 
- **Requerimientos  Funcionales:**  Declaraciones  de  los  servicios  que  el  sistema debe proporcionar, describiendo las acciones o tareas específicas que los usuarios podrán realizar con el sistema. Se enfocan en el "qué" del sistema. 
- **Requerimientos  No  Funcionales:**  Declaraciones  de  las  cualidades  o restricciones  que  el  sistema  debe  cumplir  durante  su  operación,  tales  como rendimiento, seguridad, usabilidad, confiabilidad y escalabilidad. Se enfocan en el "cómo" el sistema debe funcionar. 
- **Sistemas  de  Información:**  Conjunto  de  componentes  interrelacionados  que recolectan, procesan, almacenan y distribuyen información para apoyar la toma de decisiones y el control en el DATIC. 



|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

4. **CONTENIDO Y DESARROLLO** 

A continuación, se presentan los lineamientos tecnológicos para la implementación del sistema de información. 

1. **CUMPLIMIENTO DE ESTÁNDARES Y NORMATIVIDAD VIGENTE** 

El sistema debe cumplir con la siguiente normatividad y estándares, asegurando su desarrollo, implementación y operación bajo los lineamientos establecidos: 

- Guía  para  el  Desarrollo  e  Implementación  de  Sistemas  de  Información (MAGT04.04.01.P002.G001): El sistema se desarrollará e implementará siguiendo las metodologías y mejores prácticas definidas en esta guía interna de la Alcaldía de Santiago de Cali para la creación de software. 
- Lineamientos  del  Ministerio  de  Tecnologías  de  la  Información  y  las Comunicaciones  (MinTIC):  Se  adoptarán  los  lineamientos  del  MinTIC  para  la modernización  y  digitalización  de  procesos  institucionales,  garantizando  la interoperabilidad y el cumplimiento de los estándares nacionales en materia de tecnología. 
- Normatividad  Vigente  en  Seguridad  de  la  Información  y  Protección  de  Datos Personales: El sistema garantizará el cumplimiento de la normatividad colombiana aplicable  en  seguridad  de  la  información  y  protección  de  datos  personales, incluyendo la gestión y el tratamiento adecuado de la información sensible de la ciudadanía, la implementación de medidas de seguridad robustas y el respeto por los derechos de los titulares de los datos. 
2. **DIMENSIONAMIENTO DEL SISTEMA** 

Los siguientes valores son un estimado de las métricas del sistema, sin embargo, el proveedor  deberá  validar  estas  métricas  basándose  en  los  requerimientos  del sistema:  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

- **Métricas de usuarios:** 



|Número de usuarios administradores: **5** |
| - |
|Número total de usuarios en el sistema: **60** |
|Número de usuarios concurrentes en el Sistema: **15** |

- **Métricas de Almacenamiento:** 

Número de videos, imágenes a cargar por hora: **0**  Número de emails a enviar por hora: ![](Aspose.Words.e2f36099-380d-4e61-8831-09ecc6503c89.002.png)**0 Mb** Tamaño promedio de videos: ![ref2]**0 Mb** 

Tamaño promedio de Imágenes: **0 Mb**  ![ref2]

- **Métricas de Transacciones y Disponibilidad:** 



|Número de consultas estimadas por hora: **30** ||||
| - | :- | :- | :- |
|Tiempo de disponibilidad: **24h/7d** ||||
|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

**Capacidad de Servidor**  



|**Desarrollo** |**QA** |**Producción** |
| - | - | - |
|<p>Aplicación y Base de Datos </p><p>4 vCpu, 16gb Ram, 150gb Almacenamiento. </p>|<p>Aplicación: </p><p>4 vCpu, 16gb Ram, 150gb Almacenamiento. </p>|<p>Aplicación: </p><p>8 vCpu, 16gb Ram, 150gb Almacenamiento. </p>|
||<p>Base de Datos: </p><p>4 vCpu, 16gb Ram, 200gb Almacenamiento. </p>|<p>Base de Datos: </p><p>4 vCpu, 16gb Ram, 200gb Almacenamiento. </p>|

3. **DESCRIPCIÓN DETALLADA DE LOS REQUERIMIENTOS FUNCIONALES Y NO FUNCIONALES DE LA SOLUCION** 

Este  sistema  se  concibe  como  una  herramienta  estratégica  para  la  captura, procesamiento, análisis y visualización de datos en tiempo real, facilitando la gestión proactiva de los recursos tecnológicos. Su propósito fundamental es empoderar a la Alcaldía  con  capacidades  avanzadas  para  la  toma de decisiones estratégicas, la optimización  del  uso  de  la  infraestructura  tecnológica  y  la mejora continua en la administración  de  los  sistemas  de  información  que  soportan  las  operaciones municipales. 

1. **REQUERIMIENTOS FUNCIONALES** 



|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
1. ### **Módulo de Administración de Recursos de TI** 
1. Registrar y gestionar recursos de infraestructura contratados: 
   1. Tipo:  Nube  (AWS,  Google,  Oracle,  etc.),  On-premise,  Servicios  de terceros. 
   1. Especificaciones: CPU, memoria, almacenamiento, red, licencias, etc. 
   1. Fecha de contratación, proveedor, duración, costos. 
1. Visualizar recursos disponibles por tipo de infraestructura. 
1. Cálculo  automático  de  recursos  disponibles/restantes  basado  en  el  consumo registrado. 
1. Búsqueda y Filtrado: El sistema permitirá realizar búsqueda, filtros por diferentes criterios  y  la  exportación de los registros en diferentes formatos (CSV, Excel, PDF). 
2. ### **Módulo de Registro y Caracterización de Sistemas de Información** 
1. Registro y gestión de cada sistema: 
   1. Nombre del sistema. 
   1. Organismo propietario. 
   1. Descripción funcional. 
   1. Usuario(s) objetivo: internos, transversales, ciudadanos. 
   1. Ambiente del sistema: Producción, Prueba, Desarrollo. 
   1. Estado: Activo, en mantenimiento, dado de baja. 
1. Detalles de infraestructura por sistema: 
- Tipo de despliegue: Nube u on-premise. 
- Proveedor si aplica (AWS, Oracle, etc.). 
- Recursos consumidos (CPU, memoria, almacenamiento, etc.). 
- IPs, puertos y configuración de red. 
- Base de datos usada (tipo, nombre, versión). 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

- Servicios relacionados (correo, backups, DNS, seguridad). 
3. Búsqueda y Filtrado: El sistema permitirá realizar búsqueda, filtros por diferentes criterios  y  la  exportación de los registros en diferentes formatos (CSV, Excel, PDF). 
3. ### **Módulo de Proyección y Planeación de Capacidad** 
1. Registro y gestión de nuevos sistemas planeados: 
- Recursos estimados. 
- Ambiente destino. 
- Fechas tentativas de implementación. 
2. Proyecciones automáticas: 
- Crecimiento de demanda por mes / año. 
- Recomendaciones de contratación futura. 
- Alertas de capacidad insuficiente. 
4. ### **Módulo de Solicitud de Nuevos Recursos** 
a.  Solicitud de ampliación o creación de recursos por los usuarios 

autorizados: 

- Formulario por sistema existente o nuevo. 
- Selección de tipo de ambiente. 
- Justificación. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

1. Recursos solicitados. 
2. Flujo de aprobación: 
   1. Envío a área técnica. 
   1. Evaluación y respuesta. 
   1. Registro en el histórico. 
5. **Módulo de Control de Recursos y Reportes** 
1. Tableros e indicadores: 
- Consumo global y por organismo. 
- Recursos disponibles vs usados. 
- Consumos por ambiente. 
- Costos asociados. 
- Tendencias de crecimiento. 
2. Reportes descargables (PDF/Excel) para: 
- Recursos consumidos. 
- Contrataciones vigentes. 
- Proyecciones de capacidad. 
6. **Módulo de Administración de Usuarios y Roles** 
1. Perfiles de acceso: 
- Administrador central. 
- Líder de TI por organismo. 
- Consultor. 
- Auditor. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



2. Permisos por módulo y acción. 
2. Auditoría de acciones realizadas por usuario. 

**Nota:** Se debe realizar un refinamiento de los requerimientos con el equipo de Datic y Los usuarios finales.** 

**Nota:** Se debe realizar un refinamiento de los requerimientos con el equipo de Datic y Los usuarios finales.** 

2. **REQUERIMIENTOS NO FUNCIONALES** 

sobre el sistema, lo que permitirá realizar mejoras continuas.  

1. Integración con LDAP o Active Directory. 
1. Seguridad en la transmisión de datos (uso de TLS). 
1. Soporte para múltiples sesiones simultáneas. 
1. Alta disponibilidad del sistema. 
1. Interfaz gráfica amigable para la consulta de contratos. 
1. Integración con plataformas externas de monitoreo si aplica. 
1. Flujo de trabajo configurable. 
1. Firma electrónica de documentos. 
1. Escalabilidad del sistema para gran volumen de datos. 
1. Búsqueda y filtrado eficiente por tipo, estado y ubicación. 
1. Generación de reportes en tiempo real. 
1. Soporte multiusuario sin afectar el rendimiento. 
1. Visualizaciones dinámicas e interactivas (gráficos, KPIs). 
1. Diseño responsivo (compatible con dispositivos móviles). 
1. Actualización automática de datos. 
1. Alta disponibilidad del catálogo. 
1. Exportación detallada de la información del sistema. 
1. Control de versiones y estados del sistema (pruebas, producción, migrado). 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



19. Sistema en línea con métricas actualizadas. 
19. Escalabilidad para crecimiento de recursos. 
19. Registro cifrado de eventos críticos. 
19. Compatibilidad con normativas de seguridad de la información (ej. ISO 27001). 
19. Cumplir con las guías y lineamientos para la implementación y despliegue de sistemas de información que dispone la alcaldía. 
4. **USABILIDAD Y ACCESIBILIDAD**  Para aplicaciones WEB: 
1. La solución implementada o adquirida debe ser 100% WEB.**  
1. La  solución  debe  presentarse  al  usuario  en  sus  interfaces  y/o  formulario  en idioma español.**  
1. El  contenido  del  sistema  debe  cumplir  con  las  pautas  de  accesibilidad  al contenido  de  la  Web  para  todo  tipo  de  usuarios  independientemente de sus capacidades.** 
1. Las  pautas  WCAG  de  la  W3C  (www.w3c.org  )  cuentan  con  priorización  en niveles A, AA y AAA; se requiere que cumpla con el nivel AA de la web 2.0. De Igual manera es necesario tener en cuenta el “Manual de Gobierno Digital”.**  
1. Cumplir con la norma NTC 5854, sobre accesibilidad.**  
1. El sistema debe considerar el acceso a población con discapacidad visual y/o auditiva, teniendo en cuenta los principales estándares de la W3C para facilitar el acceso al mismo, manteniendo la estructura inicial.**  
1. Widgets que permiten que el contenido sea accesible (alto contraste, aumentar zoom, Acces key, STT (speech to text, browse a loud)).**  
1. Los URLS amigables deben ser únicos. (Un enlace sólo podrá accederse por su identificador único y por su único URL amigable).**  
1. Validación  del  código  con  W3C.  Utilizar  como  referencia  herramientas  de validación como TAWDIS y W3C.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



10. Cumplimiento de las 10 heurísticas de Nielsen (Visibilidad del estado del sistema, relación  entre  el  sistema  y  el  mundo  real,  control  y  libertad  del  usuario, consistencia y estándares, prevención de errores, reconocer más que recordar, flexibilidad  y  eficiencia  de  uso,  estética  y  diseño  minimalista,  ayuda  a  los usuarios  a  reconocer,  diagnosticar  y  recuperarse  de  errores,  ayuda  y documentación).**  
10. El sistema debe ser responsivo.**  
10. El  sistema  implementado  debe  funcionar  correctamente  en  todos  los navegadores Firefox, Chrome, Opera, Safari, en su última versión estable.**  
10. El  sistema  de  información  implementado  debe  aplicar  el  instrumento  de usabilidad y accesibilidad con el porcentaje de aceptación de la alcaldía.**  
5. ## **AUTENTICACIÓN Y CONTROL DE ACCESO**  
La plataforma debe permitir por parametrización la integración con el Directorio Activo de  la  entidad  para  los  usuarios  que  se  encuentran  registrados  en  este  sistema. Igualmente, la plataforma debe tener su propio sistema de autenticación para aquellos usuarios no registrados en el Directorio Activo, esto debe ser parametrizable.  

En el Directorio Activo, residen las políticas de seguridad y contraseñas de usuario, para  el  inicio  de  sesión  de  los  usuarios.  Si  la  aplicación  requiere  características especiales en la complejidad de contraseña tiene la posibilidad de autenticarse dentro de un grupo del Directorio Activo que tiene esa política específica.  

La autenticación debe tener en cuenta dos controles básicos. El primer control debe considerar bloquear a nivel de aplicación el usuario si tiene más de tres (3) intentos fallidos,  el  Directorio  Activo  realizará  el  bloqueo  de  sesión  después  de  tres  (3) autenticaciones  fallidas.  El  segundo  control  es que la aplicación cierre sesión a los cinco  (5)  minutos  de  inactividad  y  deba  iniciar  sesión  nuevamente  si  esta  cierra automáticamente**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
6. ## **SEGURIDAD**  
La plataforma debe ser auditada en cuanto a capacidad (prueba de estrés) y seguridad (OWASP Top 10 – en su última versión oficial.) durante el periodo de pruebas antes de pasar a producción.**  

Se  debe entregar la documentación con los resultados de la auditoría de seguridad efectuada a la aplicación. Una vez terminada la etapa de pruebas**  

Se deben guardar siempre las transacciones hechas por los usuarios para posterior auditoría.  siempre  considerando  buenas  prácticas.  Mediante  esta  funcionalidad  se deben poder conocer todas y cada una de las acciones ejecutadas por los usuarios, de tal forma que se tiene un control estricto sobre quién realiza modificaciones, adiciones, consulta o borrado de datos. Debe tener como mínimo las siguientes funcionalidades: se debe registrar información detallada por fecha, hora, módulo, nombre del contenido, acción realizada, nombre de usuario que realizó la acción (Interno de la aplicación o por servicio web) y la IP desde la cual se ejecutó la acción, entre otros.**  

Se debe considerar la definición de roles, permisos y control de acceso de usuarios a la aplicación y a los diferentes módulos de la aplicación.**  

Mantener buenas prácticas de seguridad para el desarrollo web desde el comienzo del proyecto y durante el desarrollo del mismo, para lo cual se deberá informar cual es la metodología o norma seleccionada para el desarrollo seguro**  

Se deberá informar las especificaciones técnicas del sistema operativo y librerías que deban  instalarse, así como los requerimientos de máquina del servidor y durante el tiempo de soporte de la aplicación, se reportará hasta que versión de sistema operativo Linux y componentes se puede actualizar sin afectar la aplicación.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

Definir y documentar los permisos exactos de los usuarios del sistema operativo. No se permitirá permisos root para usuarios de aplicación en el sistema operativo**  

Definir  y  documentar  los  permisos  que  requiere  la  aplicación  sobre  los  archivos  y directorios del servidor, preferiblemente read-only**  

Definir tipo y tamaño de archivos recomendado para subir al sistema de forma segura y que  se  obligue  a  usar  sintaxis  adecuada,  sin  etiquetas,  sin  espacios  o  caracteres especiales**  

La administración del sistema y la carga de archivos por parte de los administradores debe realizarse únicamente desde la red interna**  

El sistema debe quedar abierto a implementaciones de controles criptográficos en la comunicación (https) de la información**  

La arquitectura de la solución debe estar separada por capas: Frontend, Backend y base de datos.**  

No se debe permitir el envío o cambio de parámetros por URL**  

Para los formularios públicos de entrada y consulta de datos, la comunicación entre la aplicación  y  la  base  de  datos  será  a  través  de  servicios evitando que se haga de manera  directa,  cualquier  otra  forma  debe  ser  aprobada  por  el  Departamento Administrativo de Tecnologías de la Información y las Comunicaciones.**  
7. ## **ARQUITECTURA, METODOLOGÍA, FASES Y PLATAFORMA TECNOLÓGICA**  


|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

El desarrollo e implementación de los sistemas de información deberá seguir los lineamientos de la guía “G.SIS.01 Guía del dominio de Sistemas de Información” de la estrategia Gobierno en línea. 

A continuación, se definen las recomendaciones técnicas: 
1. ### **Arquitectura de software para desarrollo de sistemas de información.** 
Los  desarrollos  de  sistemas  de  información  deben  construirse con una arquitectura SOA orientada a servicios (Rest, SOAP) y no monolítica**  

Una Arquitectura de servicios con interface de usuario RIA (Rich Internet Applications) donde el funcionamiento de la aplicación se separa en backend y la interfaz de usuario, en  el  backend  se  crean  servicios  los  cuales  implementan  pequeñas  porciones  del funcionamiento  de  toda  la  aplicación  de  forma  independiente,  pero  se  permite  la intercomunicación  entre  los  mismos,  y  se  exponen  mediante  un  controlador  frontal siguiendo una especificación definida (API. En la cual se hace una descripción detallada de los servicios, indicando parámetros de entrada y de salida con sus respectivos tipos de datos y validaciones). 

El controlador frontal tiene como función la administración de las peticiones, el manejo de las sesiones, la validación de usuarios y la administración de las conexiones a la base de datos además de resolver el servicio o conjunto de servicios y la acción que va a dar respuesta a cada petición.**  

Debe tener una arquitectura en capas: Backend, Frontend y base de datos Debe tener disponible  servicio  web  de  sus  procesos  para  interoperar  con  otras  aplicaciones existentes. Ver escenario 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

![](Aspose.Words.e2f36099-380d-4e61-8831-09ecc6503c89.004.png)
2. ### **Metodología y fases para la implementación de la solución.**  
La  metodología  de  gestión  de  proyectos  que  se  adopte  debe  corresponder  al planeamiento de un ciclo de vida considerando fases como la ideación, planeamiento, ejecución y post entrega del proyecto, las cuales deben ser documentadas.  

Se deberán realizar mesas de trabajo para el levantamiento de requerimientos y diseño del sistema. 

En estas etapas se deben elaborar:  

Actas de las reuniones y talleres  

Historias de usuario y especificaciones funcionales  

Se deberán elaborar prototipos interactivos de alta fidelidad (tales como mockup) de los componentes  del  sistema  de  información  antes  de  proceder  a  su  desarrollo.  Estos prototipos permitirán validar y refinar el análisis de requerimientos y el diseño.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

Los prototipos deberán ser probados y validados de forma interactiva por los usuarios funcionales.**  

Los artefactos que se deben generar en el desarrollo e implementación del sistema son:**  

1. En esta etapa debe participar como mínimo el equipo o personal de calidad del organismo y el líder del proceso.**  
1. Documento de arquitectura de la solución y dimensionamiento de los recursos de hardware y software de toda la plataforma.**  
1. Diseño de la Interfaz del sistema.**  
1. Diagrama de casos de uso.**  
1. Diagrama  de  los  organismos  Diagrama  de  clases,  contiene  las  clases  más relevantes del sistema.**  
1. Vista de componentes o módulos del sistema: corresponde a los diagramas con los componentes o módulos del sistema de información y su relación entre ellos.**  
1. Diagrama de secuencias: para las funcionalidades más relevantes del sistema, mostrando  cómo  interactúan  los  diferentes  componentes  propuestos  por  la arquitectura.** 
1. Modelo de datos, corresponde a los Diagramas con las entidades del sistema de información  y su relación entre ellas, se debe elaborar teniendo en cuenta la Guía del metamodelo de datos del Departamento de Planeación Municipal**.** 

Una  vez  se  tenga  el  modelo  de  datos,  este  debe  ser  validado  y  aprobado  por  el Departamento Administrativo de Planeación y el DATIC antes de la implementación**  

1. Diccionario de datos, descripción de las entidades y atributos que conforman el modelo  de  datos.  (El  diccionario  debe  estar  documentado  y  debe  incluir  la descripción de la función y/o significado de cada tabla y campo) de acuerdo a los lineamientos del Departamento Administrativo de Planeación de la entidad.  
1. Vista  de  despliegue  físico,  vista  que  muestra  cómo  va  a  estar  desplegado físicamente el sistema de información.  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



3. Diagrama de red: El diagrama de red muestra de forma simplificada el recorrido que  tomaría  una petición para ser procesada. En este diagrama se destacan elementos  tales  como  balanceador  de  carga,  Firewall,  Servidores,  Database Firewall, etc.  
3. Diagrama  de  despliegue  lógico:  Diagrama  que  muestra  cómo  va  a  estar desplegado  lógicamente  el  sistema  de  información,  indicando  por  ejemplo  la relación entre los paquetes y los módulos del sistema.  
3. Vista de interoperabilidad, Muestra: a) los Servicios que expone el sistema, y su relación con los sistemas internos y externos que lo usan. b) Servicios expuestos por otros sistemas internos o externos, y su relación con el sistema que se está implementando.  c)  Para  cada  servicio  expuesto  o  usado,  indicar  el  tipo  de integración: archivos planos, webservices, acceso a base de datos, ETL, EAI, entre otros.  
3. ### **Manuales** 
Se  deben  elaborar  y  entregar los siguientes manuales en Idioma español de forma física y digital:  

1. **Manual técnico** 

El manual técnico debe incluir los siguientes componentes:  

- Versión del documento y fecha de la versión** 
- Versión del sistema de información.**  
- Pre-requisitos de instalación del sistema: Sistema operativo de los servidores de aplicaciones y base de datos, marca y versión de la base de datos, marca y versión  de  los  servidores  de  aplicaciones,  navegador,  configuraciones  de seguridad, etc.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |



- Frameworks y estándares: Nombres y versiones de los frameworks y estándares bajo los cuales está construido el sistema.**  
- Artefactos y diagramas generados.**  
- Modelo entidad relación del sistema.**  
- Scripts de instalación del sistema.**  
- Diagrama de servicios expuestos por el sistema.**  
- Manual o guía de instalación del sistema: Paso a paso con las instrucciones de instalación y configuración del sistema.**  
- Guía con la estructura y descripción del código fuente** 
2. **Manual de usuario**.**  

El manual de usuario debe estar en línea, incorporado dentro de la aplicación. Los componentes que deben tener son:  

- Versión del documento y fecha de la versión**  
- Versión del sistema de información.**  
- Manual de uso del sistema: Paso a paso de uso de las principales opciones del sistema. Incluya imágenes para cada paso.**  
- Preguntas frecuentes que pueden realizar los usuarios y su respectiva respuesta. Manual de operación: En este manual se debe detallar la secuencia lógica de los comandos a nivel de sistema operativo para poner en marcha el sistema y su base de datos, para detener o bajar el sistema y sus componentes, evaluar el estado del sistema (sus componentes o servicios que requiere el sistema para su buen  funcionamiento),  este  manual  no  puede  ser  mayor  a  3  páginas  como máximo y está dirigido al área de infraestructura.** 
- Los formularios descargables y transaccionales deben contener un demo, guía o ayuda  de  diligenciamiento.  El  proceso  de  Administración  de  TIC  dará  los lineamientos en este tema.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
4. ### **Plataforma de desarrollo** 
La  plataforma  de  desarrollo  se  definirá  en  conjunto  con  la  empresa desarrolladora de Software, enmarcadas en las recomendaciones establecidas en la Guía de desarrollo de Datic. 
8. ## **SISTEMA CON APERTURA DE DATOS**  
El desarrollo e implementación del sistema de información debe seguir los lineamientos, orientaciones  y  buenas  prácticas  definidas  por  el  Ministerio  de  Tecnologías  de  la Información y las Comunicaciones para la implementación de estrategias de apertura y reúso de datos abiertos. Con el fin de poder ser utilizados, reutilizados y redistribuidos libremente por cualquier persona natural o jurídica en la creación de servicios derivados de los mismos.  

La  implementación  de  este  componente  debe  incluir las orientaciones dadas por el Departamento  Administrativo  de  Planeación,  Oficina  de  Transparencia  y  el  proceso Administración de Tecnologías de la Información y las Comunicaciones.  

1. Se deberá cumplir con los lineamientos definidos en la guía de dominio de datos de la alcaldía de Cali.**  
- GUÍA PARA LA DOCUMENTACIÓN DE SISTEMAS Y BASES DE DATOS**  
- GUÍA PARA LA CONSTRUCCIÓN DE DICCIONARIOS DE DATOS** 
2. Implementar la adecuada gestión de riesgos y la calidad de los datos, priorizando la  disponibilidad  de  la  información  de  forma estructurada, de manera que se puedan identificar los atributos, características, registros, conceptos y dominios de datos. Igualmente, se debe evaluar la necesidad de adelantar proyectos de 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

depuración y actualización de datos, así como el fortalecimiento de controles de seguridad y mecanismos de aseguramiento de su calidad en los sistemas de información.**  
9. ## **TRAZABILIDAD DE LA INFORMACIÓN Y DE LAS OPERACIONES**  
- Deben  tener  trazabilidad  todas  las  operaciones  efectuadas  en  el  sistema (adición, registro, consulta, modificación, borrado de datos), indicando usuario interno  o  externo  (servicios  web)  que  la  realiza,  fecha  y  hora,  operación efectuada, IP de la máquina desde donde se originó la operación. Las consultas y reportes también deben quedar registrados.**  
- Deben tener trazabilidad todas las operaciones que se efectúen a la cuenta o perfil de un usuario, como por ejemplo el cambio de organismo, inicialización de clave, activar o desactivar usuarios, cambios de roles o permisos, entre otros.**  
- Deben tener trazabilidad los ingresos de los usuarios en el sistema (inicio de sesión) registrando el usuario, la IP y tiempo de conexión.**  
- Deben  tener  trazabilidad  todas  las  operaciones  realizadas  con  sistemas externos.**  
- Deben tener trazabilidad todas las operaciones que realizan los administradores del sistema**  
10. ## **ADMINISTRACIÓN DEL SISTEMA**  
La  solución  que  se  implemente  debe  contar  con  un  módulo  de  administración  del sistema. El sistema debe ser completamente parametrizable.** 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
11. ## **COMPONENTE DE INTEGRACIÓN / INTEROPERABILIDAD**  
El sistema interoperará con: 

a. El Directorio Activo, para la validación de Usuarios del sistema. 

En las opciones de monitoreo en línea de los activos tecnológicos, de debe desarrollar la funcionalidad en caso de no poderse integrar con alguna utilidad para este propósito.  

Los servicios que se implementen deben ser SOAP y RESTful, con validación de todas las entradas en el servidor que proteja contra ataques de inyección SQL y NoSQL y autenticación basada en sesión para autenticar un usuario cada vez que se realice una solicitud en un método del servicio web, lo anterior usando las mejores prácticas. 
12. ## **MIGRACIÓN DE LOS DATOS** 
1. Elaborar plan de migración de datos.  
1. Realizar el proceso de migración de datos (Carga de datos)  
1. Realizar pruebas que demuestren una migración satisfactoria Elaborar informe de  migración  de datos que contenga como mínimo: Procedimiento efectuado, listado  y  número  de  registros  de  las  fuentes  originales,  listado  y  número de registros migrados satisfactoriamente por cada fuente de información, listado y número  de  registros  no  migrados  por cada fuente de información, problemas encontrados, como se corrigieron, problemas quedan sin corregir.  
1. Se  deben  entregar  los  scripts  de  migración  debidamente  documentados internamente  en  formato  documento,  .txt  y  como  lo  exige  el  proceso  de Administración de TIC. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
13. ## **REALIZAR EL PROCESO DE PRUEBAS Y ASEGURAMIENTO DE CALIDAD DE LA SOLUCIÓN, GARANTIZANDO UNA IMPLEMENTACIÓN DE ÓPTIMA CALIDAD Y RENDIMIENTO**  
Se deben generar los siguientes tipos de pruebas: 

1. Pruebas de funcionalidad e integración del sistema  
1. Pruebas de rendimiento y tiempo de ejecución  
1. Pruebas de seguridad Pruebas de protección de datos (Habeas data)  
1. Pruebas de stress en simulación de alta concurrencia.  

Se deberá entregar un plan de pruebas y su respectivo informe de ejecución, siguiendo los  lineamientos  establecidos  en  la  Guía  del  dominio  de  Sistemas  de  Información (G.SIS.01) del Ministerio de Tecnologías de la Información**  

Todo el plan de pruebas debe construirse y ejecutarse con el líder funcional del proceso que se está automatizando, y los usuarios que el líder determine. Estas pruebas deben documentarse  mediante  el  formato  CASO  DE  PRUEBA  y  deben  ser  aprobadas  y firmadas  por  el  líder  del  proceso  automatizado.  El  porcentaje de aceptación de las pruebas no puede ser inferior al 95%. En referencia las pruebas funcionales estas se deben hacer a todos los requerimientos que estén dentro del alcance del contrato o desarrollo**.** 
14. ## **TRANSFERENCIA DE CONOCIMIENTO**  
En este proceso se debe incluir:  

1. Capacitación dirigida a usuarios administradores del sistema. Especificando el número de horas de la capacitación y el número de usuarios a capacitar.  
1. Capacitación  a  usuarios funcionales. Especificando el número de horas de la capacitación y el número mínimo de usuarios a capacitar. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

3. Entrega de listados de asistencia y actas de los procesos de capacitación.**  
15. ## **GARANTIZAR EL USO Y APROPIACIÓN DE LOS SISTEMAS**  
Uso  y  apropiación  es  el  proceso  de  vincular  a  las  personas  en  el  uso  adecuado, oportuno, pertinente y eficiente de la tecnología (productos, procesos y sistemas) con el fin  de  facilitar  la  realización  de  las  actividades,  el  desarrollo  de  los  procesos  y  la productividad de los diferentes usuarios en sus respectivas organizaciones. 

` `La estrategia de uso y apropiación prepara a la Entidad pública o privada para abordar, adaptarse  al  cambio  y  gestionar  los  efectos  generados  por  éste  al  establecer  el monitoreo y evaluación del impacto del uso y apropiación de los proyectos de TI.  

***POLÍTICAS  DE  OPERACIÓN  DEL  PROCESO  GESTIÓN  DE  LA  INNOVACIÓN DIGITAL***  

Todos los Organismos de la entidad que requieran desarrollar una iniciativa TI deben trabajar  de  manera  articulada  con  la  Subdirección  de  Innovación  Digital  en  la conceptualización, formulación, despliegue y seguimiento de una estrategia de uso y apropiación  para  lograr  una  integración  técnica  y  operativa  que  posibilite lograr las transformaciones planteadas, con el desarrollo de la iniciativa TI y el despliegue de la estrategia de uso y apropiación.  

Para la creación de la estrategia deberá, contemplar las acciones recomendadas por la ***GUÍA PARA LA IMPLEMENTACIÓN DE ESTRATEGIAS DE USO Y APROPIACIÓN*** y para garantizar la adopción de la estrategia debe considerar los 5 pilares del cambio (Conciencia, Compromiso, Conocimiento, Capacidad y Cultura) que permiten medir el desempeño  de  los  elementos  previstos  y  el  impacto  en  la  implementación  de  una estrategia de Uso y Apropiación TI.**  

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

16. **INSTALAR, CONFIGURAR, AFINAR Y PONER EN OPERACIÓN LA SOLUCIÓN**  En este proceso se debe incluir:  
1. El contratista realizará la instalación y parametrización de la solución, software y servicios  requeridos, inicialmente en el ambiente de pruebas dispuesto por el Departamento  Administrativo  de Tecnología de Información y Comunicaciones (DATIC).  En  este  ambiente,  el  equipo  de  Calidad  y  los  usuarios  designados llevarán a cabo pruebas internas. Una vez superadas satisfactoriamente tanto las pruebas  del  contratista  como  las  internas,  el  contratista  procederá  con  la instalación y parametrización en los servidores de producción.  
1. El contratista realizará la optimización integral del sistema (incluyendo sistema operativo, servidor web, base de datos y servicios asociados) para garantizar un rendimiento y seguridad óptimos de la plataforma.  
1. Entregar los manuales de usuario, técnicos y guías de instalación del sistema desarrollado,  cumpliendo  con  la  guía despliegue de sistemas de información: [GUIA DE DESPLIEGUE DE SISTEMAS DE INFORMACION.](https://sig.cali.gov.co/app.php/staff/document/viewPublic?index=1192) 
1. Garantizar el acompañamiento presencial después de la instalación y puesta en marcha  de  la  solución  hasta  que  se  constate  el  correcto  funcionamiento  y estabilidad de los servicios y sistemas afectados con la implementación de la solución, por lo menos durante diez (10) días hábiles consecutivos. (Nota: en este párrafo se colocan 10 días de acompañamiento presencial como ejemplo, los cuales pueden disminuir o subir de acuerdo a lo crítico del sistema).  
17. ## **SOPORTE DE LA SOLUCIÓN, NIVELES DE SERVICIO Y TIEMPO DE** RESPUESTA A INCIDENTES REPORTADOS 
El soporte técnico debe ser en Colombia. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

El soporte de la solución debe tener vigencia de un (1) año contado a partir del recibido  a  satisfacción  por  parte  del  supervisor  del  contrato,  formalizado mediante acta. 

El oferente deberá establecer los canales oficiales para la recepción y atención de  las  solicitudes,  de  acuerdo  a  los  niveles  de  servicio,  entre  los  cuales  se definirán como mínimo: 

- Teléfono Fijo 
- Teléfono móvil 
- Correo electrónico 

A continuación, se definen los niveles de servicio que en términos de cantidad de eventos y tiempo de respuesta deben ser cumplidos por parte del oferente como parte del servicio de soporte y garantía: 
1. ### **TIPO DE INCIDENTES**  
**PRIORIDAD CATEGORÍA 1** – Servicio interrumpido 

- Ha ocurrido una falla que inhabilita por completo la ejecución de todas las funcionalidades y los servicios involucrados en este proyecto.  

**PRIORIDAD CATEGORÍA 2** – Servicio degradado  

- Ha  ocurrido  una  falla  que  ocasiona  que  al  menos  una  de  las funcionalidades o servicios involucrados no opere bajo los parámetros normales.  
- Ha  ocurrido  una  falla  que  degrada  el  desempeño  (Tiempo  de respuesta) de al menos una funcionalidad o servicio involucrado en el proyecto. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |
2. ### **TIEMPO DE RESPUESTA A INCIDENTES REPORTADOS** 
El  contratista  deberá  cumplir  estrictamente  con  los  siguientes  tiempos  de respuesta contados a partir del reporte de la incidencia por parte del Municipio de Santiago de Cali, de acuerdo a la categorización de la prioridad. 



|**Prioridad** |**Atención Remota** |**Atención en Sitio** |
| - | - | - |
|Prioridad 1 |\*30  minutos  (Sin restricciones  de  horario  no hábil) |\*1 Hora (Sin restricciones de horario no hábil) |
|Prioridad 2 |\*2 Horas Hábiles |\* Horas Hábiles |

5. **MANTENIMIENTO DEL SISTEMA** 

Cualquier error que se presente durante el siguiente un (1) año a la firma del acta de cierre y aceptación del proyecto, debe ser soportado por el proveedor siempre que no se hayan realizado modificaciones a la misma por parte de terceros.  

Se deben realizar 4 mantenimientos del sistema durante un año (uno cada tres meses), contado a partir del recibo a satisfacción. Estos mantenimientos incluyen afinación  del  sistema  y  base  de  datos,  actualizaciones  del  sistema,  logs  del sistema y servidores, así como también velar por el cumplimiento y control de los estándares de usabilidad y accesibilidad. 

El proponente dentro del marco del servicio de garantía por uno (1) año debe realizar  pruebas  de  seguridad  (Ethical  hacking)  y  corrección  de  las vulnerabilidades encontradas con una periodicidad mínima de una (1) trimestral para verificar la seguridad del sistema. 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

3. **PROPIEDAD INTELECTUAL Y LICENCIAMIENTO** 

   Los derechos patrimoniales de autor sobre obra, modelo de utilidad, invención, producto, aplicación, etc., que realice el contratista en virtud del contrato para la ejecución  de  este  proyecto, corresponden en su totalidad a la Administración Central del Municipio Santiago de Cali. El contratista conservará los derechos morales de autor. 

   El contratista entregará el código fuente a la Administración Central del Municipio Santiago de Cali - El Departamento Administrativo de Tecnología de Información y Comunicaciones. 

   ACUERDOS DE CONFIDENCIALIDAD. Establecer acuerdos de confidencialidad o de no divulgación si es necesario, identificando y documentando los requisitos que  reflejen  las  necesidades  de  la  organización  para  la  protección  de  la información de la entidad que durante el desarrollo del contrato sea conocida, compartida, transmitida, utilizada, generada, etc. 

4. **DOCUMENTOS DE REFERENCIA** 
- Guía  del  dominio  de  Sistemas  de  Información  (G.SIS.01)  del  Ministerio  de Tecnologías de la información. 
- Guía del dominio de Uso y Apropiación (G.UA.01) del Ministerio de Tecnologías de la Información  
- Guía  para  la  documentación  de  sistemas  y  bases  de  datos:  MEDE01.07.01.P003.G002 
- Guía para la construcción de: diccionarios de datos MEDE01.07.01.P003.G003 
- Caso de prueba:  MAGT04.04.01.P004.F001 
- Políticas  de  operación  del  proceso  gestión  de  la  innovación  digital:  MEDE01.08.PO001 
- Guía de despliegue de sistemas de información: MAGT04.04.01.P004.G001 

|<p>![ref1]</p><p>GESTIÓN TECNOLÓGICA Y DE LA INFORMACIÓN </p><p>ADMINISTRACIÓN DE TECNOLOGÍAS DE LA INFORMACIÓN </p><p>Y LAS COMUNICACIONES  </p>|<p>MODELO INTEGRADO DE PLANEACIÓN Y GESTIÓN (MIPG) </p><p>**GUÍA PARA EL DESARROLLO E IMPLEMENTACIÓN DE SISTEMAS DE** </p><p>**INFORMACIÓN**</p>|MAGT04.04.01.P002.G001 ||
| - | :-: | - | :- |
|||VERSIÓN |004 |
|||FECHA DE ENTRADA EN VIGENCIA |09/AFEB/2023 |

5. **ANEXOS** 
- Video de Mockup de Referencia  
Este documento es propiedad de la Administración Central del Municipio de Santiago de Cali. Prohibida su alteración o modificación por cualquier medio, sin previa autorización del Alcalde. 

Página 32 de 32 

[ref1]: Aspose.Words.e2f36099-380d-4e61-8831-09ecc6503c89.001.png
[ref2]: Aspose.Words.e2f36099-380d-4e61-8831-09ecc6503c89.003.png

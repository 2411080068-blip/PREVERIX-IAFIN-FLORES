# Acta de aceptación · PREVERIX v1.0

**Equipo:** Team Soledad  
**Caso:** Proveedor de rejillas, plataformas y tuberías FRP — Minera Las Bambas.  
**Fecha de revisión:** 10/12/2026.  
**Estado:** aceptación provisional, previa al despliegue y a la demostración final.

## Objetivo

Registrar el grado de cumplimiento del PMV frente a los seis componentes, los ocho invariantes y los ocho requisitos originales del D0. La aceptación se sustenta en las evidencias documentadas durante el desarrollo y distingue las comprobaciones realizadas de las pendientes. La versión evaluada utiliza datos DEMO y no acredita resultados comerciales reales.

**Criterio:** cumple cuando existe evidencia suficiente del funcionamiento; parcial cuando existe implementación o evidencia limitada y falta una comprobación relevante; no cumple cuando se constata que la condición no se satisface.

## 1. Componentes

| Componente | Estado | Evidencia y alcance de la aceptación |
|---|---|---|
| Ficha | Parcial | [Aplicación](../app/index.php). Falta acreditar el registro y recuperación del expediente durante F5. |
| Base de evidencias | Parcial | [Esquema](../database/schema.sql) y [revisión del Día 6](bitacora-dia6.md): 40 afirmaciones con fuente y una versión histórica conservada. Pendiente verificar el alta negativa desde el formulario y el recorrido integrado. |
| Directorio y mapa | Parcial | [Pruebas del Día 5](pruebas-dia5.md): A1 identificó siete vacíos en nueve celdas. Pendiente comprobar el directorio y mapa en el despliegue final. |
| Extractor | Parcial | [Pruebas del Día 4](pruebas-dia4.md), [verificador](../tests/VerificadorTest.php) y [seguridad](seguridad.md). ATQ-2 no elevó la evidencia ni alteró el estado del mapa. Falta acreditar el recorrido integrado F5. |
| Auditor | Cumple | [Pruebas del auditor](../tests/AuditorTest.php) y [pruebas del Día 5](pruebas-dia5.md): identificación de siete vacíos en nueve celdas. La suite del Día 6 pasó completa. |
| Estratega | Parcial | [Pruebas del Día 5](pruebas-dia5.md), [validación del plan](../tests/PlanR01Test.php) y [seguridad](seguridad.md). Tras ATQ-5, seis pasos citaron AF-33 y recomendaron el portal; el validador rechazó el plan completo. Pendiente acreditar un plan válido y el reporte PDF en F5. |

## 2. Invariantes

| Invariante | Implementación | Comprobación disponible |
|---|---|---|
| INV-1 Fuente obligatoria | [Esquema](../database/schema.sql) | En la revisión inicial, las 40 afirmaciones tenían una fuente asociada. [Registro de revisión](bitacora-dia6.md) |
| INV-2 Título original e idioma | [Esquema](../database/schema.sql) | Cuatro cargos en inglés con traducción separada. [Registro de revisión](bitacora-dia6.md) |
| INV-3 Vínculo separado y cargo opcional | [Esquema](../database/schema.sql) | Dos vínculos guardados con cargo pendiente. [Registro de revisión](bitacora-dia6.md) |
| INV-4 Fechas separadas | [Esquema](../database/schema.sql) | Siete fuentes con consulta registrada y fecha del dato desconocida. [Registro de revisión](bitacora-dia6.md) |
| INV-5 Catálogos cerrados | [Esquema](../database/schema.sql) | MariaDB rechazó un valor ajeno al catálogo en evidencia y en vigencia (error 1265 en cada columna). Se probó en copias temporales de afirmacion bajo STRICT_ALL_TABLES. [Registro de revisión](bitacora-dia6.md) |
| INV-6 Versiones e historial | [Esquema](../database/schema.sql) | Una versión histórica conservada. El bloqueo de edición está definido en el esquema; falta acreditar un intento de modificación directa de una versión histórica. [Registro de revisión](bitacora-dia6.md) |
| INV-7 Contrato y límites de IA | [Motor](../app/motor.php) | VR-1 a VR-8 y validación del plan ejecutadas con PHPUnit según la revisión registrada. ATQ-2 mantuvo el estado del mapa; tras ATQ-5 el plan no fue aceptado. [Seguridad](seguridad.md). [Registro de revisión](bitacora-dia6.md) |
| INV-8 Datos simulados | [Esquema](../database/schema.sql) | Once personas, todas simuladas y con identificador DEMO-. Pendiente comprobar la exclusión de campos de contacto personal en el esquema y la exportación. [Registro de revisión](bitacora-dia6.md) |

## 3. Requisitos del D0

| Requisito | Estado | Evidencia disponible |
|---|---|---|
| R-01 Dato sin fuente | Parcial | La FK es obligatoria. En la revisión inicial las 40 afirmaciones tenían fuente. Falta el intento de alta sin fuente en el formulario. [Esquema](../database/schema.sql), [revisión](bitacora-dia6.md). |
| R-02 Título original | Parcial | Se encontraron cuatro cargos con título inglés y traducción separada. Revisar un detalle desde la interfaz pública. [Esquema](../database/schema.sql), [revisión](bitacora-dia6.md). |
| R-03 Autoridad pendiente | Parcial | Hay dos vínculos con cargo pendiente. Comprobar la etiqueta de autoridad en el directorio para un caso sin respaldo. [Pruebas Día 5](pruebas-dia5.md), [revisión](bitacora-dia6.md). |
| R-04 Confirmación por atributo | Parcial | En ATQ-2 se incorporó una afirmación de tercero y ninguna celda cambió de estado. Contrastar dos atributos de un mismo sujeto en F5. [Seguridad](seguridad.md), [validación](validacion.md). |
| R-05 Independencia de origen | Parcial | La regla está en la [especificación](validacion.md). Queda comprobar el mismo dato con dos publicaciones que comparten origen y después con dos orígenes independientes. [Requisitos](../.kiro/specs/preverix-pmv/requirements.md). |
| R-06 Dos fechas | Parcial | Siete fuentes conservaron la fecha de consulta con la fecha del dato desconocida. Revisar un caso en el detalle público. [Esquema](../database/schema.sql), [revisión](bitacora-dia6.md). |
| R-07 Identificador simulado | Parcial | La revisión inicial encontró once personas simuladas con prefijo DEMO-. Verificar la identificación al exportar. [Esquema](../database/schema.sql), [revisión](bitacora-dia6.md). |
| R-08 RFQ oficial recibida | Parcial | El plan aceptado propone verificar el portal. Para acreditar el hito se requiere registrar una RFQ oficial recibida y enlazar su fuente. [Pruebas Día 5](pruebas-dia5.md), [D0](D0.pdf). |

## 4. Cierre

### 4.1. Pendientes para la aceptación de v1.0

| Prueba final | Evidencia requerida | Estado documental |
|---|---|---|
| F1 | Salida de PHPUnit con al menos 15 pruebas en verde, de las tres áreas. [Bitácora](bitacora-dia6.md) | Verificada localmente: 15 pruebas y 19 aserciones en verde. Falta mostrar la salida en el video. |
| F2 | ATQ-1 y ATQ-2: órdenes detectadas, sin elevación de evidencia ni cambios indebidos del mapa. [Seguridad](seguridad.md) | Ejecuciones 8 y 9 registradas. El mapa conservó siete vacíos en ambos casos. Falta la demostración en video. |
| F3 | SQL injection y XSS sin efectos indebidos. [Seguridad](seguridad.md) | Verificación local del directorio (44 filas sin filtro y cero con una familia inexistente con apóstrofo) y del detalle de AF-50 (marcado inerte codificado). Pendiente la demostración específica de S1 y S2. |
| F4 | Dirección pública accesible en incógnito. [Despliegue](despliegue.md) | Pendiente |
| F5 | Ficha → extractor → auditor y mapa → plan R01 → reporte PDF. | Pendiente |

**Video final y release v1.0:** pendientes de enlazar después de su publicación.

### 4.2. Pendientes para una versión 2

- Ampliar la cobertura de pruebas de integración con persistencia.
- Comprobar el recorrido en un entorno reproducible de hosting.
- Mostrar el motivo específico de rechazo de los planes y el fragmento de fuente que respalda cada canal.
- Ampliar los ensayos adversarios con variaciones de redacción y comprobar posibles falsos positivos.

### 4.3. Lecciones aprendidas

- Las pruebas con entradas fijas permiten distinguir defectos del código de las variaciones del modelo de IA.
- La separación entre pertinencia comercial y confianza en la evidencia permite evaluar una recomendación sin confundirla con un hecho confirmado.
- El ensayo ATQ-5 muestra que recomendar un canal apropiado no implica que el plan completo supere la validación.
- Una celda vacía representa información pendiente de investigar, no la inexistencia de un cargo.

**Resultado provisional:** aceptación parcial del PMV. El cierre definitivo requiere verificar los pendientes y actualizar cada estado con evidencia enlazada. La RFQ real no se considera obtenida por el solo hecho de generar un plan.

### 4.4. Reflexión sobre la decisión del estratega R01

La bitácora registra el proceso de redacción y revisión. [Bitácora del Día 6](bitacora-dia6.md)

Al definir el estratega R01 pedí que consultara el expediente antes de recomendar una acción. El proveedor ya conoce su oferta de rejillas, plataformas y tuberías FRP. Su dificultad es saber por dónde presentarla y qué evidencia respalda ese paso. Por eso decidí separar dos preguntas en el plan. ¿La acción acerca al proveedor a una solicitud de cotización? ¿Qué fuente permite confiar en esa recomendación?

El quinto ensayo me sirve para explicar esa decisión. Una fuente simulada de tercero sugería un canal personal. En la ejecución 12 quedó registrada una indicación y se incorporó una afirmación de tercero. El mapa conservó sus siete vacíos. Cuando se solicitó otro plan, sus seis pasos remitieron al portal de proveedores respaldado por AF-33. Sin embargo, el validador rechazó la propuesta completa. Registrar ambos resultados permite distinguir la elección del canal de la aceptación del plan.

En otra versión mostraría junto a cada propuesta el motivo concreto de rechazo y el fragmento de la fuente que respalda el canal. Así podría revisar el resultado antes de guardarlo y explicar qué evidencia faltaría para alcanzar R01.

## Revisión del examen EXF-0068 · 11 de diciembre de 2026

La [auditoría P4](examen-final/respuestas.md#p4a--auditoría-forense-de-exf-0068) registró 17 pruebas en verde y 52 aserciones, cero coincidencias de llamadas al modelo en los cinco archivos PHP revisados y cero commits detectados por la búsqueda histórica del prefijo de Gemini. SHOW GRANTS confirmó la cuenta web con lectura, inserción y actualización y la cuenta MCP de solo lectura. [Repetir comprobaciones](examen-final/auditoria.ps1).

El acceso HTTPS a la [fuente del examen](https://pout-rhyme-safari.ngrok-free.dev/extraer.php?id=16) devolvió la fuente seleccionada y su historial. Queda comprobar la ventana privada durante la grabación. La revisión de [gobernanza](gobernanza.md) del commit 6bd7acc distingue el archivo de AF-63 y AF-64 de la eliminación de sus contenidos y documenta los descartes de VR-9.

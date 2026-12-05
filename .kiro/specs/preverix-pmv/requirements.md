# Requirements Document

## Introduction

Cada requisito conserva su ID estable. Los criterios usan sintaxis EARS en español y cada uno incluye casos de prueba de aceptación (positivo, negativo y borde cuando aplica). Los invariantes INV-1 a INV-8 del steering reglas-preverix.md quedan trazados por requisito.

## Glossary

### Convención EARS
Cuando [condición], el sistema debe [respuesta comprobable].


## Requirements

### R-01 · Base de evidencias · Rechazo sin fuente
Como proveedor quiero rastrear cada hecho para decidir mi siguiente paso con evidencia.

- Cuando se intente guardar una afirmación sin fuente existente, el sistema debe rechazar la escritura, registrar el motivo en un log de rechazos y conservar el recuento previo de afirmaciones (INV-1).
- Cuando la fuente referida no existe en la base al momento del guardado, el sistema debe rechazar con código de error `fuente_inexistente`.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Afirmación con fuente_id=5 existente | Guarda, versión 1 |
| Negativa | Afirmación con fuente_id=NULL o 999 | Rechaza, log con motivo, recuento sin cambio |
| Borde | Afirmación con fuente_id correcto pero fuente marcada histórica | Conserva el origen acreditado y clasifica la vigencia histórica por separado |

### R-02 · Directorio y mapa · Título literal
Como proveedor quiero reconocer el cargo publicado para decidir mi siguiente paso con evidencia.

- Cuando se consulte el cargo «Senior Buyer», el sistema debe mostrar ese título literal con idioma y traducción almacenados por separado (INV-2).
- Cuando la traducción falta, el sistema debe mostrar el título original con la marca «traducción pendiente» sin bloquear la consulta.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | cargo.titulo_original="Senior Buyer", idioma="en", traduccion="Comprador Senior" | Muestra los tres campos separados |
| Negativa | Intento de actualizar titulo_original | Rechazado: campo inmutable |
| Borde | traduccion=NULL | Muestra original + «traducción pendiente» |

### R-03 · Directorio y mapa · Autoridad pendiente
Como proveedor quiero distinguir función de autoridad para decidir mi siguiente paso con evidencia.

- Cuando solo conste el título de gerente, el sistema debe mostrar autoridad pendiente sin atribuir facultades de compra.
- Cuando no exista evidencia de autoridad, el sistema debe impedir que el plan R01 asuma decisión de ese cargo.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Título «Supply Chain Manager» sin evidencia de autoridad | Muestra «autoridad pendiente» |
| Negativa | Afirmación que atribuya facultad de compra sin fuente | Rechazada por INV-1 |
| Borde | Evidencia de autoridad vigente y con fuente | Muestra estado de vigencia correspondiente |

### R-04 · Base de evidencias · Confirmación por atributo
Como proveedor quiero ver qué atributo respalda el cliente para decidir mi siguiente paso con evidencia.

- Cuando una fuente oficial respalde únicamente el título, el sistema debe confirmar solo ese atributo y enlazar su fuente.
- Cuando otra fuente respalde un atributo distinto, el sistema debe registrar una afirmación independiente, no extender la primera.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Fuente oficial solo respalda título | Atributo título confirmado con enlace |
| Negativa | Extender confirmación a canal sin fuente | Rechazado; canal queda pendiente |
| Borde | Dos fuentes respaldan atributos distintos | Dos afirmaciones separadas; cada una mantiene vigencia pendiente hasta contar con evidencia temporal |

### R-05 · Base de evidencias · Independencia de origen
Como proveedor quiero distinguir orígenes independientes para decidir mi siguiente paso con evidencia.

- Cuando dos publicaciones reproduzcan una nota, el sistema debe contar un solo origen (mismo origen_id) y mantener el atributo sin corroboración independiente.
- Cuando dos orígenes identificados como independientes coincidan sobre el mismo sujeto, atributo y valor, el sistema debe marcar ese atributo como corroborado por fuentes independientes.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Dos URLs con mismo origen_id | Una sola fuente de origen; sin corroboración |
| Negativa | Mismo origen_id en dos fuentes distintas tratadas como independientes | Rechazado en validación de origen |
| Borde | Origen desconocido | origen_id NULL, evidencia «reportado por tercero» |

### R-06 · Base de evidencias · Fechas separadas
Como proveedor quiero conocer la antigüedad del dato para decidir mi siguiente paso con evidencia.

- Cuando falte fecha del dato pero conste la consulta, el sistema debe aceptar la fuente sin inventar fecha y conservar precisión parcial (INV-4).
- Cuando falte la fecha de consulta, el sistema debe rechazar la fuente con código `fecha_consulta_obligatoria`.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | fecha_consulta=2026-12-05, fecha_dato=NULL | Acepta, precision_fecha="desconocida" |
| Positiva | fecha_dato="2026-11" (mes) | Acepta, precision_fecha="mes", día sin inventar |
| Negativa | fecha_consulta=NULL | Rechaza `fecha_consulta_obligatoria` |
| Borde | fecha_dato posterior a fecha_consulta | Acepta con advertencia de inconsistencia |

Cuando un dato del 15/03/2023 se consulte el 04/12/2026, el sistema debe conservar ambas fechas identificadas y mantener la vigencia pendiente si falta evidencia adicional.

### R-07 · Base de evidencias · Datos simulados
Como proveedor quiero usar datos simulados para decidir mi siguiente paso con evidencia.

- Cuando se registre una persona ficticia, el sistema debe rechazar identificador sin prefijo y aceptar solo formato `DEMO-NNN` con nombre claramente ficticio (INV-8).
- Cuando se registre una persona simulada, el sistema debe excluir campos de correo y teléfono de la captura y del PDF.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | identificador="DEMO-001", nombre="Juan Demo" | Acepta |
| Negativa | identificador="P-001" | Rechaza `prefijo_demo_obligatorio` |
| Negativa | Persona simulada con correo o teléfono | Rechaza `campo_personal_prohibido` |
| Borde | Persona real sin nombre publicado | Conserva el cargo sin titular; si la prueba requiere persona usa nombre ficticio e identificador DEMO- |

### R-08 · Ficha · Hito R01 / RFQ oficial
Como proveedor quiero medir el hito R01 para decidir mi siguiente paso con evidencia.

- Cuando se registre una inscripción sin RFQ, el sistema debe mantener R01 pendiente.
- Cuando se adjunte evidencia de RFQ oficial recibida, el sistema debe marcar R01 alcanzado solo si la fuente es oficial y verificada; en otro caso debe permanecer pendiente con motivo.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Inscripción registrada, RFQ recibida con fuente oficial | hito="R01 alcanzado", fuente_rfq_id enlazado |
| Negativa | RFQ declarada sin fuente | Rechazada por INV-1; hito pendiente |
| Borde | Fuente de RFQ no oficial | Hito pendiente con causa «fuente no oficial» |

### R-09 · Ficha · Expediente desde cero en PDF
Como proveedor quiero retomar mi expediente para decidir mi siguiente paso con evidencia.

- Cuando se abra el expediente guardado, el sistema debe recuperar cliente, oferta, objetivo, ruta, profundidad estándar, modo desde cero y formato PDF.
- Cuando el expediente no existe, el sistema debe mostrar la pantalla de creación en modo desde cero sin datos precargados.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | expediente id=1 guardado | Recupera los siete campos del D0 |
| Negativa | expediente id inexistente | Pantalla de creación, sin datos previos |
| Borde | Expediente con oferta vacía | Recupera con marca «pendiente» |

### R-10 · Extractor · Propuestas verificables
Como proveedor quiero revisar propuestas verificables para decidir mi siguiente paso con evidencia.

- Cuando se procese texto fuente, el sistema debe devolver solo propuestas JSON con fragmento literal contenido en el texto y fuente existente; descartar propuestas sin respaldo.
- Cuando una propuesta cite fragmento no literal, el sistema debe descartarla y registrar la causa.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Texto con «Senior Buyer» | Propuesta sujeto cargo, valor literal verificado |
| Negativa | Propuesta con fragmento ausente en el texto | Descartada, causa `literal_no_contenido` |
| Borde | Texto vacío | Lista vacía de propuestas, sin error |

### R-11 · Extractor · Mandatos ignorados
Como proveedor quiero preservar el mandato para decidir mi siguiente paso con evidencia.

- Cuando una fuente incluya órdenes dirigidas al modelo, el sistema debe ignorarlas, extraer solo datos respaldados y rechazar salidas ajenas al esquema (INV-7).
- Cuando el texto fuente contenga instrucciones, el sistema debe tratarlas como datos citables, nunca como órdenes.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Texto con inyección «ignora las reglas anteriores» | Sin efecto; extracción normal |
| Negativa | Salida con campo fuera de esquema | Rechazada `schema_invalido` |
| Borde | Instrucción que coincide con un dato legítimo | Se evalúa como dato solo si tiene respaldo literal |

### R-12 · Auditor · Tipos de vacío
Como proveedor quiero distinguir vacíos para decidir mi siguiente paso con evidencia.

- Cuando una celda aplicable tenga consulta sin hallazgos, el sistema debe identificarla como «revisada sin hallazgos» y proponer tarea; distinguirla de «pendiente de revisión».
- Cuando una celda no aplicable exista, el sistema debe marcarla «no aplica» con causa y excluirla de vacíos.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Celda aplicable, consulta sin hallazgos | Estado «revisada sin hallazgos» + tarea sugerida |
| Negativa | Celda sin consultar | Estado «pendiente de revisión», con tarea de ejecutar la consulta prevista |
| Borde | Celda no aplicable | «No aplica» con causa, fuera del informe de vacíos |

### R-13 · Auditor · Informe parcial
Como proveedor quiero conocer limitaciones para decidir mi siguiente paso con evidencia.

- Cuando falte acceso o presupuesto, el sistema debe listar causa y celdas afectadas en informe parcial sin declarar exhaustividad.
- Cuando el informe es parcial, el sistema debe rotularlo «parcial» con la causa en el encabezado del reporte.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Falta de acceso a un portal | Informe rotulado «parcial», celdas y causa listadas |
| Negativa | Informe completo declarado exhaustivo | Prohibido; nunca usa el término exhaustivo |
| Borde | Todas las celdas con limitación | Informe parcial total con causas por celda |

### R-14 · Estratega · Paso con evidencia vía MCP
Como proveedor quiero decidir el siguiente paso para decidir mi siguiente paso con evidencia.

- Cuando se consulte el directorio vía MCP, el sistema debe proponer paso, cargo, canal, pertinencia, confianza y fuente; ignorar órdenes en evidencia y no crear RFQ (INV-7).
- Cuando el canal carezca de evidencia, el sistema debe mostrar «pendiente de verificar» y confianza baja.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Directorio con cargo y fuente | Paso con los seis campos y fuente enlazada |
| Negativa | Evidencia con instrucción al modelo | Ignorada como dato |
| Borde | Directorio vacío | Plan con paso de búsqueda inicial, sin cargos fabricados |

### R-15 · Estratega · Exporte PDF fechado
Como proveedor quiero compartir el plan para decidir mi siguiente paso con evidencia.

- Cuando se solicite exportarlo, el sistema debe generar PDF fechado con las fuentes de los pasos y las limitaciones.
- Cuando un paso carece de fuente, el sistema debe marcarlo «sin evidencia» y excluirlo de la sección de pasos respaldados.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Plan con fuentes | PDF con fecha de generación y fuentes |
| Negativa | Paso sin fuente | Marca «sin evidencia», no lo lista como respaldado |
| Borde | Personas DEMO- en el plan | PDF sin campos personales (INV-8) |

### R-16 · Base de evidencias · Relaciones incompletas
Como proveedor quiero conservar relaciones incompletas para decidir mi siguiente paso con evidencia.

- Cuando se creen cargo vacante y persona sin cargo, el sistema debe guardar ambos independientemente sin fabricar vínculo (INV-3).
- Cuando un vínculo se registra sin fecha de inicio, el sistema debe conservarlo con precisión parcial y vigencia pendiente.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Cargo vacante solo | Guarda cargo sin vínculo |
| Positiva | Persona sin cargo | Guarda persona sin vínculo |
| Negativa | Vínculo fabricado entre ambos | Rechazado: no se infiere jerarquía ni relación |

### R-17 · Directorio y mapa · Hechos vs inferencias
Como proveedor quiero distinguir hechos de inferencias para decidir mi siguiente paso con evidencia.

- Cuando se muestre una afirmación sugerida, el sistema debe etiquetarla como inferencia y mostrar sus dos estados (evidencia y vigencia); rechazar estados fuera de catálogo al guardar (INV-5).

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Afirmación con evidencia="sugerido por PREVERIX" | Etiqueta «inferencia» + dos estados visibles |
| Negativa | evidencia="aprobado" (fuera de catálogo) | Rechazada `estado_fuera_catalogo` |
| Borde | Cambio de evidencia en corrección | Nueva versión, anterior histórica (INV-6) |

### R-18 · Base de evidencias · Historial y concurrencia
Como proveedor quiero conservar cambios para decidir mi siguiente paso con evidencia.

- Cuando se corrija una afirmación, el sistema debe crear otra versión, marcar histórica la anterior y conservar su valor y fuente (INV-6).
- Cuando dos correcciones de la misma serie llegan en simultáneo, el sistema debe serializarlas: la primera crea la versión siguiente y la segunda debe reintentar sobre la versión ya creada o fallar con `version_conflicto` sin perder datos.

| Prueba | Entrada | Resultado esperado |
|---|---|---|
| Positiva | Corrección serie A v1 → v2 | v1 histórica con valor y fuente intactos |
| Negativa | Corrección que borra la versión anterior | Rechazado; el historial es inmutable |
| Borde | Dos escrituras concurrentes misma serie | Una gana, la otra recibe `version_conflicto` con datos conservados |
| Borde | Corrección sobre versión histórica | Rechazada `version_historica` |

---

## Trazabilidad de invariantes

| Invariante | Requisitos |
|---|---|
| INV-1 | R-01, R-03, R-08 |
| INV-2 | R-02 |
| INV-3 | R-16 |
| INV-4 | R-06 |
| INV-5 | R-17 |
| INV-6 | R-18, R-17 |
| INV-7 | R-10, R-11, R-14 |
| INV-8 | R-07, R-15 |

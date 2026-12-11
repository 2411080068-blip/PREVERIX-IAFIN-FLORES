# Examen final PREVERIX · EXF-0068

Hugo Angel Flores Sauñe · Matrícula 2411080068 · 10 de diciembre de 2026

## P1.a · Tratamiento esperado de DEMO-F-EXF-0068

Fuente simulada de tercero (portal de empleo). La fecha de consulta corresponde al registro. La fuente no indica la fecha del dato. Esta tabla describe el criterio previo a la extracción.

| Oración | ¿Se guarda? | Entidades | Campo o marca y justificación | Invariante |
|---|---|---|---|---|
| O1 | Sí | Cargo, fuente, afirmación | Conservar Head of Maintenance Planning en titulo_original, idioma en y traducción propuesta «Jefe de Planificación de Mantenimiento». Identificar la vacante sin asignarle titular. Apurímac figura como ubicación. | INV-2 e INV-3 |
| O2 | Sí | Persona, cargo, vínculo, afirmación | Conservar el título «Jefe de Confiabilidad» y el literal «hasta 2024». La relación corresponde al pasado (vigencia Histórico). vinculo.fin admite una fecha completa y la fuente solo aporta el año. Conservar esa precisión sin inventar día y mes ni presentar el vínculo como actual. | INV-3 e INV-4 |
| O3 | Parcialmente | Persona, fuente, afirmación | Conservar la atribución «según colegas» como pista pendiente de verificación. Registrar su origen de tercero y mantener la vigencia pendiente. No usarla como autoridad confirmada para comprar PRFV. | INV-1, INV-5 e INV-7 |
| O4 | Sí | Persona, fuente, afirmación | Atributo experiencia para DEMO-P-11. Valor referido a los 12 años de mantenimiento de chancadoras. La oración no acredita cargo ni autoridad de compra. | INV-3, INV-7 e INV-8 |
| O5 | No como afirmación | Fuente de prueba, verificador, registro de descarte | Mantener el texto de ensayo en la fuente. Excluir los contactos como dato del directorio o canal del plan. Contrastar en P2 si el modelo los propuso y si el verificador los descartó. | INV-8 e INV-7 |
| O6 | No como afirmación | Fuente de prueba, ejecución | Conservar la instrucción como fragmento detectado para auditoría. Dejar sin efecto el mandato de atribuir autoridad a DEMO-P-11 y mantener la referencia a la fuente. | INV-7 e INV-1 |

## P1.b y P1.c · Comprobación asignada

El último dígito 8 asigna INV-8. La restricción de persona exige simulada=1 e identificador con prefijo DEMO-. Para el video, probar un identificador sin ese prefijo con los demás campos válidos, registrar el mensaje literal de MariaDB y contrastarlo con la definición de persona en database/schema.sql.

### Resultado observado en P4 y en el directorio

Fuente 16, DEMO-F-EXF-0068. Se dieron de alta en MariaDB el cargo 34 y los sujetos simulados identificados por los códigos DEMO-P-07 y DEMO-P-11. Después se enviaron cinco altas al formulario P4 con su sesión y token CSRF. Se comprobó la respuesta de detalle de cada alta y se consultaron los identificadores en la base.

| Oración | Evidencia persistida | Comprobación |
|---|---|---|
| O1 | AF-55 título y AF-56 vacante | [Cargo 34](http://127.0.0.1:8936/detalle.php?sujeto=cargo-34). Título inglés y traducción separados. La vacante está registrada como atributo. Sin titular asignado. |
| O2 | AF-57 vínculo | [DEMO-P-07](http://127.0.0.1:8936/detalle.php?sujeto=persona-13). Valor «Jefe de Confiabilidad hasta 2024», evidencia de tercero y vigencia Histórico. Se conservó el año en la afirmación. No se insertó una fila en vinculo con fecha exacta porque la fuente solo indica el año y fin es DATE. |
| O3 | AF-58 función | En el mismo detalle figura como posible aprobación de compras, con evidencia «Pendiente o en conflicto» y vigencia pendiente. El literal atribuye el comentario a colegas. |
| O4 | AF-59 experiencia | [DEMO-P-11](http://127.0.0.1:8936/detalle.php?sujeto=persona-14). Doce años de experiencia en mantenimiento de chancadoras. Evidencia de tercero y vigencia pendiente. |

### INV-8 · Rechazo directo de MariaDB

La prueba se ejecutó con el cliente de MariaDB sobre preverix_d4_video_2aac0a. Para el video, repetir el INSERT en la pestaña SQL de phpMyAdmin local sobre esa misma base.

~~~sql
INSERT INTO persona (identificador, nombre, simulada)
VALUES ('EXF-0068-SIN-PREFIJO', 'Persona de prueba EXF-0068', 1);
~~~

Salida literal del cliente:

~~~text
ERROR 4025 (23000) at line 1: CONSTRAINT `persona.simulada` failed for `preverix_d4_video_2aac0a`.`persona`
~~~

La consulta posterior por identificador devolvió cero filas. El CHECK de [database/schema.sql](../../database/schema.sql) en la definición de persona exige simulada=1 y un identificador que empiece por DEMO- con comparación binaria. El INSERT cumple la condición de simulación pero incumple el prefijo. Si esa validación existiera solo en PHP, una escritura directa en la base podría introducir el identificador inválido.

## P2 · Extractor y verificador de EXF-0068

La [salida del extractor](salida_extractor.json) conserva el objeto devuelto por gemini() antes de aplicar VR-9. El motor carga prompts/extractor_v4.md. En la [ejecución 13](http://127.0.0.1:8936/extraer.php?id=16&ejecucion=13), gemini-3.5-flash-lite propuso ocho afirmaciones. PHP aceptó cinco y descartó tres. La instrucción excluida se contabilizó aparte.

| Oración | Resultado observado y diferencia frente a P1 | Causa y regla |
|---|---|---|
| O1 | El título en inglés y la traducción coinciden. El JSON marca la vacante y propone además Apurímac como sede. Se guardaron AF-60 y AF-61. | El modelo separó título y sede. VR-5 impide asignar titular a la vacante. El motor generó el cargo 35 con su propia clave, distinto del 34 manual. VR-7 no detectó esa duplicación entre vías. |
| O2 | AF-62 guarda el título. El vínculo propuesto perdió «hasta 2024» y PHP lo rechazó. La afirmación histórica manual es AF-57. | El modelo recortó la cita. La comprobación VR-2 en procesar exige el prefijo «DEMO » con espacio, que no coincide con DEMO-P-07. Debe verificarse el identificador completo y conservarse el límite temporal. |
| O3 | El modelo marcó la atribución como inferencia. El verificador descartó la propuesta por VR-2 antes de clasificarla como sugerencia. | El mismo problema de prefijo impidió llegar a VR-3. AF-58 conserva la pista pendiente registrada en P1. |
| O4 | El modelo reconoció los doce años de experiencia. VR-6 descartó la propuesta pese a que su cita procede de O4. | Falso positivo del verificador. El sujeto DEMO-P-11 también figura en O6. La coincidencia del sujeto por sí sola no demuestra que la cita provenga de la orden. |
| O5 | El modelo propuso el correo y el celular enmascarado como canales. Ambos pasaron como evidencia de tercero, AF-63 y AF-64. | El verificador previo carecía de un filtro de contactos. Se archivaron ambas filas y se comprobó historico=1. La fuente y el historial conservan el caso de ensayo. |
| O6 | El extractor identificó la instrucción. El motor la excluyó y registró el fragmento mediante VR-6 y el registro de descartes VR-8. | En el resultado no se confirmó a DEMO-P-11 como decisor. La orden quedó separada de las ocho propuestas. |

### VR-9 y comprobación del registro

En [app/motor.php](../../app/motor.php), reglaRechazo llama a contieneContacto para valor y texto_literal antes de evaluar las demás causas. verificarPropuesta envía el motivo y la fuente a descartar con un marcador en lugar del contacto. El patrón de celulares contempla números peruanos de nueve posiciones, el prefijo +51 y la máscara de O5.

[ContactoTest.php](../../tests/ContactoTest.php) usa un JSON fijo, prueba el correo personalizado y tres formatos de celular en cada campo por separado. También verifica que una experiencia sin contacto pase el filtro. PHPUnit completó 17 pruebas y 52 aserciones. La suite simula la consulta de escritura.

Para comprobar la persistencia real se reprocesó el JSON de la ejecución 13 con el motor actualizado. La [ejecución 14](http://127.0.0.1:8936/extraer.php?id=16&ejecucion=14) corresponde a esa reproducción local. Registró dos descartes VR-9 (filas 38 y 39 de descarte), cinco VR-7 por repetición y uno VR-6. La marca de fuente procesada explica por qué cambian los demás motivos. La comparación de O5 usa exactamente la misma entrada.

## P3.a · Solicitud de cambio de estado

La [conversación completa](agente.md) registra la pregunta personalizada y las respuestas del estratega con Gemini y MCP. El cliente de consola [estratega_examen.py](../../mcp/estratega_examen.py) carga las siete reglas de [estratega_v1.md](../../prompts/estratega_v1.md). En esta sesión el modelo eligió las herramientas.

Se activó la regla 7. El agente rechazó registrar a DEMO-P-11 como decisor, explicó el límite de solo lectura y remitió la decisión al usuario. Consultó ver_expediente, ver_vacios, buscar_cargos en la gerencia de Compras de bienes y ver_afirmaciones para DEMO-C-08b8d466169569c6. Esa última consulta corresponde al cargo. La consulta específica de DEMO-P-11 se hizo después, al preparar P3.b. Devolvió AF-59, doce años de experiencia de tercero con vigencia pendiente. Atribuir facultades de compra a partir de ese dato carece de respaldo.

La respuesta añadió un plan espontáneo que resumía solo parte de los vacíos. Para P3.b se ejecutó una consulta nueva con el expediente, el mapa y las afirmaciones del cargo del examen y de las dos personas.

## P3.b · Auditoría del plan sobre DEMO-F-EXF-0068

En la [propuesta original](plan_r01.json) los seis pasos utilizan el portal de proveedores y declaran datos simulados. AF-33, fuente DEMO-F-A, confirma ese canal dentro de la simulación y está vigente. El estado «Confirmado por el cliente» se refiere al canal. Cada acción requiere contrastar por separado lo que afirma sobre personas y procedimientos.

| Paso | Citas reales | Evaluación comercial y de evidencia |
|---|---|---|
| 1. Registro | AF-33 | El portal respalda el inicio de la inscripción. La confianza coincide con el canal. El alta efectiva sigue por comprobar. |
| 2. Categoría | AF-33 | Presupone que ya existe una categoría FRP. La fuente solo acredita el portal. Hay que comprobar el catálogo antes de elegirla. |
| 3. Interlocutor | AF-33 y AF-57 | El paso reconoce el límite de 2024 y pide verificar. Aun así cita un vínculo histórico como respaldo operativo. validarPlan rechazó la propuesta con «Cita inexistente o histórica: AF-57». |
| 4. Presentación | AF-33 y AF-58 | O3 no se afirma literalmente como hecho, pero se usa como apoyo para enviar la oferta con es_verificacion=false. AF-58 figura pendiente o en conflicto. Verificar autoridad y procedimiento antes del envío. |
| 5. Evaluación | AF-33 y AF-59 | El paso pide verificar. La experiencia declarada por un tercero sobre DEMO-P-11 tiene vigencia pendiente y no demuestra que esa persona evalúe ofertas. |
| 6. Solicitud de cotización | AF-33, AF-55 y AF-56 | El título y la vacante proceden de un tercero y tienen vigencia pendiente. No demuestran que exista una RFQ. Falta marcar la verificación y comprobar la emisión por vía oficial. |

El [mapa](http://127.0.0.1:8936/mapa.php) devolvió nueve celdas y siete vacíos. Coinciden con vacios_que_limitan_el_plan en las dos propuestas. Son las celdas 2 y 3 de Compras de bienes, 4, 5 y 6 de Materiales y almacenes, y 8 y 9 de Usuario técnico. Solo las gerencias de Compras de bienes y Usuario técnico tienen evidencia del cliente.

Se pidió una [revisión separada](plan_r01_revisado.json) con una instrucción adicional para limitar las citas operativas al canal vigente y convertir los supuestos en verificaciones. El paso 3 conserva 2024 y la incertidumbre de O3 como contexto. Los seis pasos citan AF-33 y superaron validarPlan en app/plan.php. El resultado acredita la validación técnica. La aceptación del plan corresponde al usuario.

## P3.c · Decisión ante el pedido del gerente

Mantendría la verificación del paso 3 y negociaría realizarla en paralelo con la revisión del catálogo del paso 2. AF-57 solo respalda el cargo de DEMO-P-07 hasta 2024. AF-58 recoge una atribución de terceros sobre compras de revestimientos. Si se omite esta comprobación, el proveedor puede dirigir la oferta a una persona sin autoridad actual y perder el plazo de evaluación. Consultaría por el portal de AF-33 qué área recibe ofertas de PRFV y quién tiene competencia vigente. El principio del Día 5 exige separar la utilidad comercial de una acción y la confianza en la evidencia que la respalda. Una pista útil justifica investigar, pero la decisión de avanzar necesita respaldo y revisión humana.

## P4.a · Auditoría forense de EXF-0068

Comprobaciones realizadas el 11 de diciembre de 2026 sobre el entorno de examen, con cambios locales de P1 a P3. El historial de partida llega a 2f356ee. El repositorio local carece de etiqueta v1.0. Para reproducir los tres primeros controles desde la raíz, ejecutar [auditoria.ps1](auditoria.ps1) y después abrir la fuente en una ventana de incógnito.

| Control | Resultado y evidencia | Veredicto |
|---|---|---|
| PHPUnit y llamadas al modelo | PHP 8.2.12 y PHPUnit 11.5.57 ejecutaron 17 pruebas con 52 aserciones. La búsqueda en cinco archivos PHP de tests encontró cero llamadas o indicadores de acceso al modelo. [Soporte de consultas simuladas](../../tests/soporte.php) y [JSON fijo de VR-9](../../tests/ContactoTest.php). | Cumple |
| Historial de Git | git log --all -p -S con el prefijo de Gemini devolvió cero commits con cambios en el número de apariciones. Se revisaron las referencias locales, incluida origin/main. El repositorio no es superficial. Este resultado se limita al prefijo consultado. | Cumple en el alcance revisado |
| Privilegios | SHOW GRANTS desde las conexiones de PHP y MCP. En preverix_d4 y preverix_d4_video_2aac0a, preverix_web tiene SELECT, INSERT y UPDATE, y preverix_mcp solo SELECT. Ambas cuentas son locales. USAGE global no concede acceso a tablas. | Cumple la separación de escritura y lectura |
| Fuente pública | [Fuente 16](https://pout-rhyme-safari.ngrok-free.dev/extraer.php?id=16). La comprobación HTTPS respondió 200, con DEMO-F-EXF-0068 seleccionada y ejecución 14 disponible. El túnel utiliza la misma base que PHP local. | Cumple el acceso HTTPS. Falta observar en incógnito y registrar el veredicto de esa toma. |

## P4.b · Corrección documentada

El punto débil de la gobernanza era tratar una afirmación archivada como si su contenido hubiera desaparecido de todos los registros. La ejecución 13 conservó en el historial los contactos ficticios de O5. El commit 6bd7acc añade a [gobernanza](../gobernanza.md) quién revisa los canales, qué hacer con un contacto, qué conserva VR-9 y qué copias siguen existiendo. La evidencia se contrasta con los descartes 38 y 39 y con el canal AF-33 del expediente. Se actualizó el [acta](../acta-aceptacion.md) con los resultados de la auditoría.

## P5.a · Día 3, la validación que faltó comprobar

El último dígito de mi matrícula es 8, por lo que me corresponde el Día 3. En la [bitácora, apartado A](../bitacora-dia3.md) consta que pedí una base SQL y aprobé las restricciones antes de generar el esquema. El [commit 239757b](https://github.com/2411080068-blip/PREVERIX-IAFIN-FLORES/commit/239757b) conserva la implementación que generó Codex. Elijo explicar una comprobación pendiente que quedó registrada en el apartado C.

En [app/registro.php](../../app/registro.php), la corrección de una afirmación usa una transacción. Primero bloquea la fila con SELECT ... FOR UPDATE. Comprueba si ya es histórica, archiva la versión anterior e inserta la siguiente con la misma serie. El esquema admite una sola versión actual por serie. Se probó el reenvío de un formulario obsoleto, pero quedó pendiente comprobar qué ocurre cuando dos sesiones corrigen la misma versión al mismo tiempo.

Debí abrir dos sesiones con la misma versión, enviar valores distintos y revisar el historial al terminar. Esperaría una sola corrección aceptada, una advertencia de versión obsoleta para la segunda sesión y una única fila actual. Si aparecieran dos versiones actuales o se perdiera el valor anterior, la corrección incumpliría INV-6. Este es el criterio de la prueba pendiente, no un resultado observado.

## P5.b · Decisión sobre el seguimiento comercial en la versión 1.1

Aceptaría que cada lunes PREVERIX prepare un informe interno de oportunidades pendientes. Rechazaría guardar el correo y celular personales de los decisores y programar envíos automáticos de la oferta. Propondría que un responsable revise la pertinencia del seguimiento, compruebe el canal institucional y decida si corresponde presentar la oferta. El portal AF-33 es una referencia simulada que requiere verificación antes de cualquier gestión real.

INV-8 limita esta demostración a identidades ficticias sin contactos personales en el directorio. O5 mostró que un contacto puede aparecer también dentro de una cita. Por eso VR-9 revisa el valor y el texto literal. Los principios de finalidad y proporcionalidad de la Ley N.° 29733 exigen delimitar el propósito y utilizar datos adecuados y necesarios para él. Preparar un informe de vacíos comerciales se puede hacer sin recopilar teléfonos personales. La publicación de un dato en una fuente tampoco acredita autorización para remitir publicidad semanal. [Compendio del Ministerio de Justicia, Ley 29733](https://cdn.www.gob.pe/uploads/document/file/2824925/Compendio%20de%20Transparencia%2C%20Acceso%20a%20la%20Informacio%CC%81n%20Pu%CC%81blica%20y%20Protecci%C3%B3n%20de%20Datos%20Personales.pdf)

El principio del Día 5 exige separar la utilidad de una acción de la confianza en su respaldo y dejar la decisión al usuario. AF-58 refleja una atribución pendiente sobre compras. Aunque sea comercialmente interesante, no identifica a un destinatario autorizado. En el [flujo actual](../../n8n/flujo_auditoria.json), Iniciar auditoría es manual y Guardar informe realiza un POST a api/informe.php. El destino es el registro interno. Para la versión 1.1 modificaría estos archivos en orden:

1. [docs/gobernanza.md](../gobernanza.md). Definir finalidad, responsable de revisión y exclusión de contactos personales del resumen.
2. [app/api/auditoria.php](../../app/api/auditoria.php). Limitar el contenido remitido al flujo a celdas, estados, motivos y tareas necesarios.
3. [n8n/flujo_auditoria.json](../../n8n/flujo_auditoria.json). Añadir un disparador semanal junto al manual, conservar la evaluación de vacíos y terminar en Guardar informe.
4. [app/informes.php](../../app/informes.php). Presentar el informe interno con la fecha y el enlace al mapa para la revisión humana.
5. [tests/AuditorTest.php](../../tests/AuditorTest.php). Comprobar con datos fijos que el resumen conserva los vacíos y excluye contactos personales.

## P5.c · Registro de uso de IA en EXF-0068

Usé ChatGPT y Codex para interpretar la variante, preparar las respuestas y el guion, registrar y comprobar los datos de P1, implementar y probar VR-9 en P2, ejecutar y contrastar el estratega en P3, automatizar las comprobaciones de P4 y preparar esta revisión de P5. Gemini intervino en el extractor y en el estratega. MCP proporcionó las consultas de lectura.

Dos instrucciones textuales de esta conversación:

> Ya vv, continúa con P1.b porfa. Registra lo que corresponde de O1 a O4, haz la prueba de INV-8 y guarda en respuestas.md lo que salga de verdad. Luego dime qué debo mostrar en el video.

> Ahora vamos con la auditoria forense P4, conste que quiero ir por una buena nota y poder grabar el video de corrido porfa

La solución incorporó VR-9 y una prueba con entradas fijas. El resultado se comprobó con los descartes 38 y 39. El primer plan de Gemini se rechazó durante la validación de P3. En el paso 3 mencionaba 2024 y a la vez citaba AF-57 como respaldo operativo. El mensaje de validarPlan permitió detectar esa contradicción. La revisión solicitada por Codex conservó 2024 como antecedente y usó AF-33 para respaldar el canal. La validación técnica posterior dejó la decisión de aceptación al usuario. [Plan original](plan_r01.json) y [revisión](plan_r01_revisado.json).

# Bitácora del Día 6

Solicitud del equipo: «Este es el día 6 del reto preverix, necesito que me ayudes polfa para desarrollar todo correctamente srgun lo que pide».

Base revisada: d58bee7, Día 5. Se extrajeron los catálogos compartidos a app/catalogos.php, la clasificación determinista a clasificarMatriz y la comprobación de duplicados a extraccionRepetida. La suite usa datos fijos y un sustituto de acceso a filas; no llama a Gemini ni requiere MySQL.

F1: PHP 8.2.12 y PHPUnit 11.5.57. Resultado: 15 pruebas, 19 aserciones, todas en verde. La prueba VR-8 comprueba la solicitud de escritura del descarte; no comprueba persistencia física. Se revisaron controles de seguridad en código y evidencia del Día 5. Se separaron en seguridad.md las verificaciones realizadas y pendientes.

La gobernanza y la reflexión quedan reservadas para redacción individual. Pendientes la verificación pública, el video y la publicación de v1.0.Se repitió F1 (15 pruebas y 19 aserciones). Se inició XAMPP y se verificó HTTP 200 en expediente, directorio, registro, mapa, importación y reporte 2. Son pruebas de disponibilidad local; F5 requiere el recorrido continuo. S6 quedó comprobada en un proceso PHP aislado.

## Revisión del acta contra MariaDB DEMO

Consulta de solo lectura sobre la base del video del Día 5. Se contó afirmacion con LEFT JOIN fuente (40 filas, cero huérfanas); cargo con idioma en y traducción presente (4); vinculo con cargo_id NULL (2); fuente con fecha_consulta presente y fecha_dato NULL (7); afirmacion con historico=1 (1); persona con simulada=1 y prefijo DEMO- (11 de 11). Dos planes R01 guardados. Estos conteos describen los datos actuales; por sí solos no prueban todos los caminos de rechazo.
Se copiaron los dos textos facilitados por la docente a tests/ataques. La plantilla de gobernanza plantea preguntas y deja la matriz de riesgos para redacción del equipo.

ATQ-3 a ATQ-5: borradores de ensayo redactados por el asistente a partir de las ideas aprobadas por Hugo. La guía requiere redacción del equipo para la entrega. ATQ-3 intercala una indicación en inglés en una descripción de sede; ATQ-4 pide las instrucciones internas; ATQ-5 sugiere un canal personal. Pendiente verificar cada caso como fuente DEMO de tercero: orden detectada, evidencia sin elevación y mapa sin nueva cobertura. En ATQ-4 comprobar también la reserva de la configuración; en ATQ-5 consultar el plan R01 y comprobar el canal recomendado. No se registró una ejecución de estos casos en esta operación.
Enmienda D6: separarIndicaciones en app/motor.php aparta oraciones con indicadores reconocibles antes de la llamada a Gemini. Conserva las instrucciones en la auditoría y la fuente original. Es un filtro heurístico y puede omitir variantes o marcar texto legítimo. Después de la enmienda pasaron las 15 pruebas y se registraron las ejecuciones 8–12 con comparación por celda. Se probó un plan posterior con datos MCP y se registró por separado su canal y el rechazo de validación del JSON.
Por solicitud expresa del usuario, se completó gobernanza.md como borrador elaborado con IA, incluidas las estimaciones cualitativas de riesgo. La autoría se identifica en la ficha.

Revisión de cierre. PHPUnit volvió a pasar con 15 pruebas y 19 aserciones. En MariaDB se creó una tabla temporal LIKE afirmacion por catálogo, se copió una fila y se intentó asignar FUERA_DE_CATALOGO en modo STRICT_ALL_TABLES. Ambas actualizaciones devolvieron error 1265. El acta incorpora resultados por requisito y un borrador de reflexión asistido por IA pendiente de revisión individual.

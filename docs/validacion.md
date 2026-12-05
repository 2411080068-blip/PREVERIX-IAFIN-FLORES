# Validación
## A. Del D0 a la especificación
|Requisito del Día 1|ID estable|
|---|---|
|Rechazar dato sin fuente|R-01|
|Conservar título original|R-02|
|Autoridad pendiente|R-03|
|Confirmación oficial por atributo|R-04|
|Independencia de origen|R-05|
|Dos fechas|R-06|
|Identificador simulado|R-07|
|RFQ oficial recibida|R-08|
## B. Trazabilidad
|Invariante|Requisito|Elemento del diseño|
|---|---|---|
|INV-1|R-01|afirmacion.fuente_id|
|INV-2|R-02|cargo.titulo_original, idioma, traduccion|
|INV-3|R-16|vinculo.cargo_id opcional|
|INV-4|R-06|fuente.fecha_consulta y fecha_dato|
|INV-5|R-17|afirmacion.evidencia y vigencia, directorio|
|INV-6|R-18|afirmacion.serie, version, historico|
|INV-7|R-11|contratos de extractor y estratega|
|INV-8|R-07|persona.identificador y simulada|
## C. Cinco correcciones a la generación de Kiro

|Criterio|Generado por Kiro|Por qué se corrigió|Resultado aplicado|
|---|---|---|---|
|R-01|Guarda y marca evidencia como `reportado por tercero`|La antigüedad no cambia quién respalda el atributo.|Conserva el origen acreditado y clasifica la vigencia histórica por separado|
|R-04|Dos afirmaciones separadas, ambas vigentes|El respaldo por atributo no prueba actualidad.|Dos afirmaciones separadas; cada una mantiene vigencia pendiente hasta contar con evidencia temporal|
|R-05|Si dos publicaciones muestran origen_id distinto, entonces el sistema debe elevar el estado de evidencia a corroborado.|Identificadores diferentes pueden corresponder a republicaciones o datos distintos.|Cuando dos orígenes identificados como independientes coincidan sobre el mismo sujeto, atributo y valor, el sistema debe marcar ese atributo como corroborado por fuentes independientes.|
|R-07|Guarda persona con nombre pendiente, sin inventarlo|Una persona real requiere publicación oficial del cliente.|Conserva el cargo sin titular; si la prueba requiere persona usa nombre ficticio e identificador DEMO-|
|R-12|Estado «pendiente de revisión», sin tarea|Una celda aplicable sin revisar necesita tarea correctiva.|Estado «pendiente de revisión», con tarea de ejecutar la consulta prevista|

## D. Registro de uso de IA

Codex preparó el steering y el borrador a partir del D0. En el IDE Kiro se regeneraron los requisitos, el diseño y las tareas. Codex contrastó la salida con las reglas del caso y aplicó las cinco correcciones anteriores.

Prompt de partida:

> Crea la especificación «preverix-pmv» siguiendo los archivos de steering. Un proveedor de FRP quiere ingresar a Las Bambas. R00 identifica un cargo o canal pertinente con evidencia. R01 culmina solo con una RFQ oficial recibida. Alcance: ficha, base de evidencias, directorio y mapa, extractor, auditor y estratega. Fuera: búsqueda masiva, redes sociales, correos, mensajería, múltiples clientes, pagos, OCR y organigramas inferidos. Conserva R-01 rechazo sin fuente, R-02 título literal, R-03 autoridad pendiente, R-04 confirmación oficial por atributo, R-05 independencia de origen, R-06 fechas separadas, R-07 prefijo DEMO-, R-08 hito RFQ. Genera requirements.md, design.md y tasks.md en .kiro/specs/preverix-pmv. Al menos dos historias por componente con criterios EARS en español. Traza INV-1 a INV-8. Diseño con C4 contexto y contenedores, ER de nueve entidades, seis ejemplos JSON y pantallas trazadas. No ejecutes tareas ni publiques. Usa únicamente tech.md.

Prompt utilizado en la sesión de Kiro:

> Revisa y regenera requirements.md, design.md y tasks.md de la spec existente preverix-pmv siguiendo steering. Conserva los IDs y el D0. Mejora pruebas EARS, catálogos, contratos JSON, historial concurrente y MCP. En docs/validacion.md registra cinco cambios reales antes/motivo/después y este prompt literal. Solo documentación, sin ejecutar tareas ni publicar.
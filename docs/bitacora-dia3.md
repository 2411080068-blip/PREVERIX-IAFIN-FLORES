# Bitácora · Día 3 · Team Soledad

## A. Prompts y herramienta

La herramienta utilizada fue ChatGPT y Codex
Se dirigió el trabajo y aprobó las restricciones antes de generar SQL. Codex generó y revisó la implementación. La aplicación ejecuta exclusivamente PHP y SQL. Se documenta la procedencia real: la sesión de generación fue la de Codex de escritorio.

**Petición inicial literal**
> Empezamos con el reto 3, quiero que sigas actuando como un Ingeniero desarrollador de soluciones viables para este 3r reto, quiero que leas el documento que te mande y luego me ayudes a desarrollarlo tal cual se solicita, considera algunas observaciones del trabajo anterior y posibles mejoras. Por ello explicame de manera detallada lo solicitado, para terminar el curso satisfactoriamente, dime despues que es lo que en si se tiene que subir para prepararlo todo, porfavor


**Revisión del esquema, antes de escribirlo**
> La guía pide confirmar las restricciones antes de escribir schema.sql. ¿Apruebas implementar INV-1 con FK obligatoria a fuente; INV-2 con título original, idioma y traducción opcional; INV-3 con cargo, persona y vínculo separados y cargo opcional; INV-4 con fechas separadas y consulta obligatoria; INV-5 con catálogos cerrados de 7 y 3 valores; INV-6 con versiones, transacción y bloqueo de cambios de valor; e INV-8 con códigos DEMO- y sin datos de contacto?

Respuesta literal: «Sí, implementar este esquema».

**Aclaración del equipo**
> Chat antes de que sigas, quiero que si haya una base de datos .sql, tenemos que tener en cuenta la rúbrica en donde se solicita una base de datos .sql, evitemos generar una base de otro tipo.

La generación abarcó esquema y semilla, después P1 (ficha), P2 (directorio), P3 (detalle) y P4 (registro e historial).

**Mejora visual**
> Chat necesito que le des una mejora visual a nuestra aplicación conservando las funcionalidades que este tiene que tener, luego me explicas los cambios que realizaste.

## B. Tres fragmentos para explicar en la demostración

1. **Fuente obligatoria**. En `database/schema.sql`, definición de `afirmacion`, `fuente_id INT NOT NULL` exige un origen y la clave foránea comprueba que ese origen exista. Aunque se omita el formulario, MySQL rechaza la fila (INV-1). El trigger validar_sujeto también impide asociar una persona de demostración a una fuente oficial.
2. **Cargo y persona independientes**. En `app/directorio.php` la consulta empieza desde cargo y desde persona, y enlaza cada conjunto con vínculo usando LEFT JOIN. Una referencia nula conserva visible el registro. Esta decisión hace posible mostrar tanto «Sin titular» como «Sin cargo conocido» (INV-3). En P3 el título original, idioma y traducción salen de campos diferentes (INV-2).
3. **Corrección atómica**. En `app/registro.php` se abre una transacción, se bloquea la versión elegida y se comprueba que siga siendo actual. Se archiva y se inserta otra fila con la misma serie. Un fallo revierte ambos pasos. La versión anterior conserva valor, fuente y estado originales. Reenviar el mismo formulario obsoleto no crea otra versión (INV-6).

**Dónde revisar cada pantalla:** P1 valida los cuatro campos antes del INSERT/UPDATE; P2 proyecta evidencia, vigencia, etiqueta de simulación y relaciones opcionales; P3 muestra la fuente y ambas fechas; P4 valida sujeto, fuente compatible y catálogos antes de escribir. Ver el marcador de simulación en P2 y P3 para INV-8, y las listas cerradas EVIDENCIA y VIGENCIA para INV-5.

## C. Tareas y pruebas

- Implementados el esquema, la semilla, la ficha con creación/edición, el directorio, el detalle y el registro/corrección. Las seis acciones R01 arrancan pendientes.
- La tarea de historial incluye bloqueo transaccional y rechazo probado del reenvío obsoleto. La prueba simultánea desde dos sesiones queda pendiente.
- El registro de rechazos de P4 usa el log de errores de PHP. Las restricciones también devuelven errores en SQL directo. El log completo de todas las rutas y la transición de R01 por RFQ quedan pendientes según tasks.md.
- Se descarta crear tablas adicionales de catálogos en esta entrega; se aplican ENUM/CHECK en las nueve entidades. Extractor, MCP, auditor de IA, n8n y estrategia quedan para días posteriores; hoy tampoco se prueba INV-7.

### Recorrido del video (máximo 3:00)

| Tiempo | Demostración en vivo |
|---|---|
| 0:00–0:15 | Mostrar el equipo, el repositorio y su último commit. |
| 0:15–0:45 | P1: crear una ficha de Las Bambas con Perú, oferta FRP y objetivo; guardar y mostrar la ficha persistida. |
| 0:45–1:20 | P2: marcar «Sin titular o sin cargo» y filtrar. Limpiar filtros. Mostrar la razón social confirmada y una pertinencia sugerida con su estilo ámbar y etiqueta Simulado. |
| 1:20–1:55 | Abrir cargo DEMO-C10 (Senior Buyer); señalar traducción, fuente y fechas. |
| 1:55–2:30 | P4: llenar todos los campos de un cargo simulado excepto la fuente. Intentar guardar. En phpMyAdmin ejecutar la prueba SQL siguiente. Volver al directorio. |
| 2:30–3:00 | En P3 abrir una afirmación versión 1 de DEMO-C2 (pertinencia propuesta), corregirla con fuente simulada y explicación; mostrar versión 2 actual y 1 histórica. |

**V1 en phpMyAdmin.** Seleccionar `preverix_d3` y ejecutar:

```sql
INSERT INTO afirmacion
(serie,version,sujeto,atributo,valor,literal,fuente_id,evidencia,vigencia)
VALUES ('V1-VIDEO',1,'cargo-10','Área','Compras','Compras',NULL,
        'Reportado por tercero','Vigencia pendiente');
```

Antes de grabar se comprobó que el POST sin fuente y el INSERT directo se rechazan sin variar el recuento. Se probaron por HTTP la traducción de Senior Buyer, el filtro de registros sin asignación, los estilos distintos, el guardado de la corrección y el rechazo del reenvío. Durante V2 se corrigió la lectura del id después del prefijo cargo-. Las pruebas locales preparan la demostración; para la calificación deben verse en el video.

## D. Enmiendas a design.md

- **País y pasos.** La ficha anterior omitía país y la acción omitía el nombre del paso. Se añadieron expediente.pais y accion.paso.
- **Simulación.** Solo persona tenía indicador. Fuente y cargo incorporan código único e indicador para aplicar DEMO- y mostrar su procedencia.
- **Versiones.** Se añadió una clave generada única por serie actual. Dentro de la misma transacción se archiva primero la anterior y después se inserta la nueva. Esto evita dos filas actuales sin alterar el valor histórico.
- **Catálogos.** En lugar de tablas auxiliares se usan restricciones en las propias entidades. Los valores de evidencia y vigencia están cerrados en MySQL. Otros campos descriptivos siguen el alcance de las cuatro pantallas.
- **Instalación.** La validación de fecha de consulta incluye una comprobación de fecha positiva porque la instalación de XAMPP ensayada puede convertir NULL en fecha cero con advertencia en un UPDATE.

## E. Fuentes oficiales · consultadas el 6 de diciembre de 2026

1. [Minera Las Bambas, Política de Cookies](https://www.lasbambas.com/politica-de-cookies). Razón social Minera Las Bambas S.A., denominación abreviada Las Bambas y dominio institucional lasbambas.com.
2. [MMG, Las Bambas – Overview](https://www.mmg.com/operations/las-bambas/). Denominación en inglés Las Bambas y ubicación en la región Apurímac, Perú.
3. [MMG, Commercial production achieved at Las Bambas](https://www.mmg.com/investors/news-centre/commercial-production-achieved-at-las-bambas-d60/). El inicio de producción comercial ocurrió el 1 de julio de 2016. Esa fecha describe el hecho histórico; la fecha de consulta se guarda por separado.

Las restantes tres fuentes son fichas simuladas de ejercicios. Los nombres de las ocho personas son ficticios. Los estados aplicados a los registros DEMO representan escenarios de prueba.

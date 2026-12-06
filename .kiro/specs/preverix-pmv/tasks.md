# Implementation Plan: Tareas de implementación pendientes

## Overview

Documentación pendiente de ejecución. Cada tarea indica requisitos e invariantes verificables y su prueba de aceptación asociada en requirements.md. Ninguna tarea se ejecuta en este documento.

## Tasks

- [x] 1. Día 3 · Crear esquema MySQL con las nueve entidades, claves foráneas, `persona.identificador` único, celda única por expediente/familia/nivel y clave única `(serie, version)` en afirmacion.
- [ ] 2. Día 3 · Migrar los seis catálogos (evidencia, vigencia, precision_fecha, estado_celda, estado_accion, canal) y probar el rechazo `estado_fuera_catalogo` desde PHP.
- [ ] 3. Día 3 · Implementar la corrección transaccional de afirmaciones con `SELECT ... FOR UPDATE`, inserto de sucesora y marcado de predecesora; probar la colisión concurrente con dos sesiones simultáneas y verificar `version_conflicto` sin pérdida de datos (R-18, INV-6).
- [ ] 4. Día 3 · Implementar el log de rechazos de escritura (fuente inexistente, fecha de consulta faltante, prefijo DEMO-, campo personal) y verificar el recuento previo sin cambio (R-01, R-06, R-07, INV-1, INV-4, INV-8).
- [ ] 5. Día 3 · Implementar la ficha PHP con los siete campos del D0, modo desde cero y seguimiento del hito R01 con `fuente_rfq_id` verificada; probar inscripción y RFQ oficial por separado (R-08, R-09).
- [x] 6. Día 3 · Crear directorio y mapa: título literal inmutable, idioma y traducción separados, autoridad pendiente, etiquetado de inferencias y rechazo de vínculos fabricados (R-02, R-03, R-16, R-17, INV-2, INV-3, INV-5).
- [ ] 7. Día 4 · Implementar el extractor Gemini con validación de JSON Schema, verificación de fragmento literal, descarte con causa `literal_no_contenido` y neutralización de mandatos embebidos (R-10, R-11, INV-7).
- [ ] 8. Día 4 · Exponer el servidor MCP Python con las cuatro herramientas de solo lectura, cuenta con `GRANT SELECT` exclusivo, prepared statements y límite de 200 filas; probar `parametro_invalido` (R-14).
- [ ] 9. Día 5 · Orquestar en n8n la auditoría de nueve celdas con estados del catálogo, distinción entre pendiente y revisada sin hallazgos, y reporte parcial rotulado con causas (R-12, R-13).
- [ ] 10. Día 5 · Generar el plan del estratega con paso, cargo, canal, pertinencia, confianza y fuente; exportar PDF fechado que marque pasos sin evidencia y excluya campos personales de personas DEMO- (R-14, R-15, INV-8).
- [ ] 11. Día 6 · Ejecutar las pruebas de aceptación de cada requisito con sus casos positivo, negativo y borde; verificar INV-1 a INV-8 con datos simulados; revisar calidad de datos y demostrar los seis componentes.
- [ ] 12. Día 6 · Contrastar las pruebas de integridad e historial con ADR-001 y ADR-002.

## Task Dependency Graph

```json
{"waves":[{"wave":1,"tasks":["1"]},{"wave":2,"tasks":["2"]},{"wave":3,"tasks":["3","4"]},{"wave":4,"tasks":["5","6"]},{"wave":5,"tasks":["7","8"]},{"wave":6,"tasks":["9"]},{"wave":7,"tasks":["10"]},{"wave":8,"tasks":["11"]},{"wave":9,"tasks":["12"]}]}
```

## Notes

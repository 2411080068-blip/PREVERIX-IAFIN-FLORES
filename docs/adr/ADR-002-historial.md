# ADR-002 · historial

## Contexto
Cambios de título o fecha deben poder reconstruirse después de exportar un reporte.

## Decisión
Versionar afirmaciones por serie en una transacción con bloqueo y clave única de versión. Mantener la fuente de cada versión.

## Alternativas descartadas
Actualizar el registro destruye evidencia previa. Guardar solo PDFs impide consultar la evolución de cada atributo.

## Consecuencias
El directorio filtra la versión actual; una vista histórica permite auditar decisiones. El almacenamiento crece con las correcciones.

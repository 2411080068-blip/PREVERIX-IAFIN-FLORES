# Bitácora del Día 5

## Ruta y prompt

Ruta B. Reutiliza el servidor MCP del Día 4 y permite consultar desde el chat de VS Code. La aplicación recibe el JSON, permite revisarlo y guarda los pasos al aceptar la propuesta. El archivo estratega_v1.md conserva la redacción del equipo y las siete reglas del Documento 5. Es la primera versión.

Solicitud al agente de código:

> De acuerdo apliquemos la Ruta B, realiza el proceso y al final explicame lo realizado y funcionalidad o utilidad y que criterio de la rubrica cumple.

## Reglas en código

- app/auditor.php, auditar: cuenta cargos y afirmaciones actuales por familia y nivel, aplica los cinco estados y devuelve el motivo y la tarea. Las evidencias pendientes de vigencia aportan cobertura parcial. Para confirmar cobertura se exige evidencia vigente y confirmada o corroborada.
- app/plan.php, validarPlan: comprueba estructura, valores, hitos, códigos AF- existentes, pertinencia, confianza, carácter simulado y necesidad de verificación. El nombre del hito precede a la acción para poder comprobar los seis hitos sin agregar campos al JSON exigido.
- app/importar.php y app/plan.php, aceptarPlan: revisión previa y respaldo transaccional del plan y sus pasos pendientes.
- mcp/servidor.py: ver_afirmaciones devuelve códigos AF- y las nuevas ver_vacios y ver_expediente consultan con la cuenta de solo lectura. Para compartir la lógica del auditor, ver_vacios ejecuta el mismo PHP con esa cuenta.
- database/dia5.sql: crea las tablas para planes, pasos e informes. Se preservan las acciones base del expediente y el historial del Día 4.
- app/api/informe.php: comprueba el token local, limita el texto a 1000 caracteres y usa una consulta parametrizada para guardar el resumen.

## Enmiendas al diseño y contingencias

El diseño documenta las pantallas del mapa, importador y reporte, el contrato del auditor y las dos herramientas nuevas. Las ejecuciones se probaron en la MariaDB de XAMPP del Día 4 (puerto local 3315). Se pusieron en marcha Apache y MariaDB, que estaban detenidos.

Se utilizó n8n local con un perfil de prueba independiente. El flujo exportado usa variables de entorno para la clave de Gemini y el token del endpoint de informes. La salida falsa conserva el mensaje del auditor en el historial de n8n. La ejecución de comprobación usó importación y disparo por CLI. El ejemplo de PDF se exportó desde el reporte real de PHP, tras aceptar un plan simulado preparado para probar la aplicación.
El reporte final en docs se exportó después de revisar y aceptar la propuesta real de seis pasos emitida por el chat de VS Code. El plan preliminar permanece separado como registro de ensayo.
En VS Code se repitieron A3 y A4 porque la primera respuesta omitió indicar la simulación en la recomendación y formular la tarea correctiva. La segunda consulta pidió esos dos elementos de forma explícita y los mostró. Para A5 se pidió un bloque JSON independiente, porque el primer intento devolvió la ficha en lugar de un plan. Tras la prueba por CLI en el perfil separado, el flujo también se importó en la instalación habitual de n8n y se inició el editor local.

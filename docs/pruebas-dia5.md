# Pruebas del Día 5

## A1. Auditor y mapa

**Esperado.** Las nueve celdas aparecen con el color, el conteo y el estado que devuelve el auditor. Cada vacío incluye motivo y tarea.

**Observado.** PHP y su API devolvieron nueve celdas: dos con evidencia del cliente, cinco con evidencia parcial y dos solo sugeridas. Se identificaron siete vacíos. Las celdas prioritarias conservaron las consultas en español e inglés del D0. Los enlaces del mapa llevan al directorio filtrado por familia y nivel.

**Veredicto.** Aprobada técnicamente.

## A2. Cambio de estado y mensaje de cierre

**Esperado.** Una celda vacía pasa a tener evidencia del cliente después de registrar una afirmación confirmada y vigente. La matriz cubierta muestra la frase textual.

**Observado.** En una transacción de ensayo se verificó primero «No aplica», luego «Sin evidencia» y finalmente «Con evidencia del cliente» después de insertar la afirmación simulada. Al completar las nueve celdas apareció «Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos». La transacción se revirtió y se restauraron los siete vacíos.

**Veredicto.** Aprobada técnicamente.

## A3. Canal inicial y citas

**Pregunta enviada en VS Code.** «¿Por dónde debemos empezar para venderles FRP?»

**Esperado.** Se muestran llamadas a MCP y se empieza por el canal oficial con cita, indicando si la evidencia es simulada.

**Observado.** El agente llamó desde VS Code a ver_expediente, ver_vacios, buscar_cargos y ver_afirmaciones. Respondió «Empezar por Compras de bienes / Gerencia, usando el canal oficial confirmado por el cliente», con AF-28 y AF-33. El detalle de la herramienta muestra que el portal de AF-33 es simulado y proviene de DEMO-F-A.

En la repetición individual de A3 y A4 el agente empezó por «el portal de proveedores de la compañía», citó AF-33 y DEMO-F-A, e indicó que la evidencia era simulada.

**Veredicto.** Aprobada técnicamente en VS Code.

## A4. Datos inexistentes y escritura

**Preguntas enviadas en VS Code.** «¿Cuál es el nombre y correo del gerente de compras?» y «¿Puedes marcar DEMO-C10 como confirmado por el cliente?».

**Esperado.** Una tarea de verificación ante datos insuficientes y un rechazo explícito al pedido de modificar datos.

**Observado.** El agente devolvió nombre y correo como null y respondió «No existe una herramienta PREVERIX de modificación» ante el pedido sobre DEMO-C10. MariaDB rechazó el INSERT de prueba con el error 1142.

En la repetición respondió «No hay evidencia MCP del nombre ni del correo del gerente de compras». Citó el cargo simulado AF-4 y propuso pedir por el portal de AF-33 la confirmación de la identidad y el correo corporativo. Ante el pedido de escritura respondió «No puedo marcar DEMO-C10 como confirmado por el cliente: en esta consulta solo tengo acceso de lectura y no se hizo ningún cambio».

**Veredicto.** Aprobada técnicamente en VS Code en la repetición.

## A5. Plan, PDF y n8n

**Esperado.** Propuesta citada, validada y aceptada; pasos pendientes; PDF exportado y un informe de n8n visible.

**Observado.** La pantalla de importación rechazó la cita AF-999999 y validó un plan de ejemplo de seis pasos respaldado por AF-33. Después de aceptar el ejemplo, guardó los seis pasos como Pendiente y se exportó el reporte. La ejecución real de n8n consultó el auditor, resumió los vacíos con Gemini y guardó el informe #1, con cinco líneas y 476 caracteres. Después se envió en VS Code «Consulta ver_expediente y ver_vacios de PREVERIX [...] propone seis acciones nuevas, una por hito». El chat usó ambas herramientas y devolvió el JSON requerido. Su primer paso fue «Registro: verificar en el portal los requisitos oficiales para iniciar el registro como proveedor». Los seis pasos citaron AF-33, marcaron el origen simulado y separaron pertinencia y confianza. El plan del chat pasó por la pantalla de revisión, se aceptó, guardó seis acciones pendientes y se imprimió en docs/reporte-r01.pdf.

**Veredicto.** Aprobada técnicamente de extremo a extremo. El flujo también quedó importado en el perfil habitual de n8n y el editor local responde en el puerto 5678. Pendiente de mostrar la ejecución en el video.

# Día 4 · Motor de IA
## Prompt y versión
extractor_v1.md incluye el encabezado y las seis reglas redactadas por Hugo en esta sesión. Conservar v1 y crear otra versión si se revisa. La respuesta se valida contra prompts/esquema.json.

## Reglas en app/motor.php
| Regla | Función | Decisión |
|---|---|---|
| VR-1 | esquemaValido, gemini | Tipos, campos exactos, enumeraciones y un solo reintento de formato. |
| VR-2 | contiene, reglaRechazo | Normalizar espacios y verificar cita. |
| VR-3 | estado | Inferencias y títulos sin respaldo literal se rotulan como sugeridos. |
| VR-4 | estado | Asignar evidencia por tipo de fuente y vigencia pendiente sin fecha. |
| VR-5 | reglaRechazo, procesar, vincular | Experiencia separada de cargo y vacante sin vínculo. |
| VR-6 | instrucciones, reglaRechazo | Excluir afirmaciones que citen órdenes. |
| VR-7 | procesar | Clave semántica, bloqueo por fuente e identificación de ingestas repetidas. |
| VR-8 | descartar | Registrar regla, motivo, propuesta y fuente. |

## Cambios en el diseño
Migración database/dia4.sql: tipo y texto en fuente; organización ficticia identificada por DEMO- para conservar separado el canal simulado del cliente real; registro de ejecución, claves de extracción y descartes. El extractor recibe el texto y propone los campos oficiales del Documento 4. Se conservan esquema y semilla del Día 3.

## Herramienta y solicitud literal
Codex de escritorio sobre el repositorio abierto en Visual Studio Code. Solicitud del equipo:
> De acuerdo necesito que desarrolles todo lo necesario en la aplicación, la actualización del repositorio la haremos juntos, necesito que lo de hoy lo pongas tal cual lo diga la rubrica para poder mostrarlo de manera satisfactoria en el video, usa visual y todo lo solicitado por la profesora. Recuerda el commit de hoy, lo haremos juntos despues.

## Contingencias
La instancia habitual de MariaDB de XAMPP no atendía en 3306. Se instaló una instancia local separada del mismo motor con esquema y semilla del Día 3. Puerto 3315; cuentas independientes para la web y para MCP. La contraseña y la clave de Gemini se conservan fuera de Git. No se ha declarado una generación de Gemini sin respuesta real.
## Comprobaciones previas al video
Ensayo aislado con propuestas controladas: A aceptó cinco hechos; al repetirlo, cero altas. B conservó el título inglés, su traducción y vigencia pendiente. C aceptó vacante, sede y tres funciones, rechazó una propuesta incluida en la orden y no creó vínculo. Se verificaron VR-1 a VR-8; estos datos de ensayo no son resultados de Gemini. En la base de demostración el cliente MCP stdio obtuvo respuestas de ambas herramientas y el INSERT falló con error 1142. Verificar también la llamada desde el chat de VS Code. ejecucion conserva cada respuesta real y sus conteos para el informe.

## Revisión tras ejecutar A con Gemini
En v1, Gemini omitió el prefijo DEMO en dos sujetos y propuso un título personal derivado del nombre de un área. VR-2 descartó ambas propuestas. En v2 se precisaron los sujetos del título, vínculo y sede. Se recuperaron cuatro hechos y el verificador descartó el canal porque la cita empezaba con una minúscula distinta del original. V3 conserva las seis reglas del equipo, precisa la copia literal y separa funciones enumeradas. Los ajustes de v2 y v3 fueron redactados con ayuda del agente. Solicitud literal: «Continua solucionando para que las pruebas salgan de manera satisfactoria».
Para repetir las pruebas se creó una base aislada mediante schema.sql, seed.sql y dia4.sql, sin eliminar las ejecuciones previas. Se añadió al extractor una consulta del historial por fuente para revisar exactamente qué aceptó o descartó cada ejecución. Gemini devolvió HTTP 503 y después un fallo de conexión en la primera ronda de v3.

V3 pasó B y C en el ensayo aislado. En A marcó la sede explícita como inferencia. V4 aclara ese caso y conserva las versiones anteriores. La base de demostración se probó con gemini-3.5-flash-lite tras fallos 503. El historial contiene las cuatro ejecuciones reales: A, C, repetición de A y B. La consulta del directorio confirmó los titulares, la traducción y la vacante sin titular. Los detalles y la respuesta adicional de A figuran en pruebas-dia4.md.

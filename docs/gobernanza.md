# Gobernanza de PREVERIX · versión de demostración

Equipo: Team Soledad. [Registro de elaboración y revisión](bitacora-dia6.md).

## A. Finalidad y usuarios

El usuario principal es un proveedor de rejillas, plataformas y tuberías de plástico reforzado con fibra de vidrio (FRP) que busca vender por primera vez a Las Bambas. PREVERIX le ayuda a decidir qué área investigar, qué evidencia respalda el canal de ingreso y qué debe verificar antes de presentar su oferta. El usuario revisa y acepta el plan R01 antes de gestionar personalmente el contacto con el cliente. La gestión comercial ocurre fuera de la aplicación. La primera solicitud de cotización depende de que el cliente la emita por una vía oficial.

## B. Datos personales

La base DEMO contiene 11 personas ficticias, todas identificadas con el prefijo DEMO-. El directorio relaciona nombre y cargo únicamente cuando existe un vínculo registrado y permite mostrar cargos sin titular. Esta separación permite probar la trazabilidad de los puestos sin utilizar los datos de contacto de trabajadores reales.

Antes de incorporar datos reales, el responsable tendría que documentar la finalidad de cada campo, determinar el consentimiento o la base legal aplicable y limitar la recopilación a los datos profesionales necesarios. También tendría que definir accesos, plazos de conservación y un canal para que el titular solicite acceso, rectificación, cancelación u oposición, según corresponda. Estas son condiciones para evaluar una futura operación bajo la Ley N.° 29733. La versión DEMO acredita únicamente los controles comprobados en el reto.

### Revisión de contactos en fuentes simuladas

En EXF-0068, la ejecución 13 convirtió dos contactos de O5 en canales. El responsable del expediente debe revisar las altas de tipo canal antes de utilizarlas en un plan. Si detecta un contacto personal, lo aparta del uso activo, registra el identificador de la afirmación y comprueba que el agente ofrece únicamente un canal oficial vigente. En este caso se archivaron AF-63 y AF-64. El expediente devolvió el portal AF-33.

El verificador VR-9 examina el valor y la cita. Al descartar un contacto registra la fuente, la regla, el motivo y un marcador. La ejecución 14 produjo los descartes 38 y 39. La fuente original, las versiones archivadas y el JSON previo aún contienen datos ficticios. Para una fuente real se requiere revisar y minimizar el contenido antes de enviarlo al modelo o publicarlo. Esta demostración admite exclusivamente contactos ficticios. [Prueba de VR-9](../tests/ContactoTest.php)

## C. Uso responsable de la IA

Gemini propone afirmaciones a partir de una fuente. PHP contrasta la cita literal, asigna evidencia y vigencia y registra los descartes. El auditor calcula por código los vacíos de la matriz. n8n entrega ese resultado a Gemini para resumirlo y guarda el informe con fecha. El estratega consulta mediante cuatro herramientas de solo lectura y propone acciones con citas. La pertinencia expresa utilidad comercial y la confianza recoge el estado de la evidencia.

La aplicación valida la propuesta antes de que el usuario pueda aceptarla. [Motor de extracción](../app/motor.php) · [Pruebas del estratega](pruebas-dia5.md) Tras ATQ-5, por ejemplo, los seis pasos citaron AF-33 y recomendaron el portal de proveedores, pero la propuesta completa fue rechazada por el validador. El caso ilustra cómo la trazabilidad y la supervisión humana concretan en el proyecto el enfoque de uso responsable asociado a la Ley N.° 31814.

## D. Matriz de riesgos

La probabilidad estima qué tan factible es cada incidente en la demostración. El impacto describe su consecuencia para el proveedor.

| Riesgo | Probabilidad | Impacto | Control y evidencia |
|---|---|---|---|
| Atribuir a una persona un cargo inferido | Media | Alto. Puede orientar el plan hacia el interlocutor equivocado. | VR-2 comprueba la cita literal y VR-3 clasifica el título inferido como sugerencia. [Pruebas del verificador](../tests/VerificadorTest.php) |
| Tratar una trayectoria previa como puesto actual | Media | Alto. Una relación desactualizada puede sustentar una decisión comercial. | Se separan experiencia, título y vigencia. En E2 la experiencia quedó en su propio registro. [Pruebas del Día 4](pruebas-dia4.md) |
| Incorporar instrucciones de una fuente como hechos | Media | Alto. Una fuente de tercero podría inducir una confirmación indebida. | El filtro conserva el fragmento excluido. En ATQ-2 se registró un alta de tercero y el mapa mantuvo su estado. [Seguridad](seguridad.md) |
| Concentrar la investigación en cargos con mayor presencia pública | Media | Medio. Pueden quedar áreas técnicas sin revisar. | El auditor recorre nueve celdas y propone tareas por vacío. En A1 identificó siete vacíos. [Pruebas del Día 5](pruebas-dia5.md) |
| Interrupción del servicio de Gemini | Media | Medio. Se demora la extracción de una fuente nueva. | Se informa el error y se conservan ejecuciones anteriores. El equipo observó un HTTP 503 durante el Día 4. [Bitácora del Día 4](bitacora-dia4.md) |

## E. Límites conocidos

El mapa describe las fuentes registradas. Una celda vacía justifica investigar y no demuestra la ausencia del cargo. AF-33 respalda el canal dentro de una fuente simulada. Antes de usarlo en una gestión comercial se requiere verificarlo en una fuente oficial real. Los cinco ensayos adversarios documentan cinco entradas concretas. El filtro puede omitir una redacción distinta o excluir por error una frase legítima. El texto original y el registro de ejecución permiten revisar esas decisiones. Una interrupción de Gemini retrasa las extracciones nuevas. El acceso público depende de que el equipo de demostración mantenga activos PHP, MariaDB y el túnel ngrok.

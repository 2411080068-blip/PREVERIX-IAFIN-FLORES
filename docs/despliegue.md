# F4 · Demostración pública de PREVERIX mediante ngrok

Ruta elegida por el equipo: opción de contingencia de la guía (2/3 en despliegue). PHP de XAMPP sirve la aplicación en 127.0.0.1:8936 con su base MariaDB DEMO local. Así se conservan los registros y disparadores del entorno de demostración.

## Preparación comprobada

- Agente ngrok 3.39.13 instalado en el directorio Preverix-ngrok de LOCALAPPDATA.
- Ficha y directorio en el puerto 8936: HTTP 200. Las solicitudes a config.php y phpmyadmin devolvieron HTTP 404.
- El servidor usa app como raíz y el router local restringe las rutas servidas. MCP y n8n siguen en el entorno local.

## Apertura del túnel

Autorizar el agente con el authtoken personal de ngrok fuera del repositorio. Con el servidor local activo, ejecutar desde PowerShell:

~~~powershell
& "$env:LOCALAPPDATA\Preverix-ngrok\ngrok.exe" http http://127.0.0.1:8936
~~~

Mantener activos el equipo, MariaDB, el servidor PHP y el agente durante la evaluación. Abrir la dirección HTTPS en incógnito desde otro equipo, entrar al directorio y consultar un detalle DEMO. Registrar la URL, fecha y resultado después de esa comprobación.

**URL pública:** [https://pout-rhyme-safari.ngrok-free.dev](https://pout-rhyme-safari.ngrok-free.dev). El 10/12/2026 se verificaron por HTTPS la ficha, el directorio y el detalle DEMO-D6-F3 con respuesta HTTP 200 desde el equipo de despliegue. Pendiente abrir el enlace en incógnito desde otro equipo para completar F4.

# PREVERIX · Team Soledad

Integrante: Hugo Angel Flores Sauñe.

PREVERIX orienta al proveedor de FRP en su primer ingreso a Minera Las Bambas.  
La ficha reúne oferta, objetivo y ruta de ingreso.  
El directorio vincula cada atributo con evidencia fechada.  
Extractor y auditor procesan textos y muestran vacíos de investigación.  
El estratega propone pasos hasta la primera solicitud oficial de cotización.

## Documentación

- [.gitignore](.gitignore)
- [.kiro/steering/product.md](.kiro/steering/product.md)
- [.kiro/steering/tech.md](.kiro/steering/tech.md)
- [.kiro/steering/structure.md](.kiro/steering/structure.md)
- [.kiro/steering/reglas-preverix.md](.kiro/steering/reglas-preverix.md)
- [.kiro/specs/preverix-pmv/requirements.md](.kiro/specs/preverix-pmv/requirements.md)
- [.kiro/specs/preverix-pmv/design.md](.kiro/specs/preverix-pmv/design.md)
- [.kiro/specs/preverix-pmv/tasks.md](.kiro/specs/preverix-pmv/tasks.md)
- [docs/adr/ADR-001-fuente-obligatoria.md](docs/adr/ADR-001-fuente-obligatoria.md)
- [docs/adr/ADR-002-historial.md](docs/adr/ADR-002-historial.md)
- [docs/validacion.md](docs/validacion.md)
- [docs/D0.pdf](docs/D0.pdf)
## Día 3 · Instalación en XAMPP

1. Iniciar Apache y MySQL en XAMPP. Entorno probado: PHP 8.2.12 con PDO MySQL y mbstring, MariaDB 10.4.32 (InnoDB). 
2. En phpMyAdmin crear una base vacía llamada `preverix_d3` con intercalación `utf8mb4_unicode_ci`. Seleccionarla antes de importar.
3. En **Importar** cargar [database/schema.sql](database/schema.sql), luego [database/seed.sql](database/seed.sql), en UTF-8. La semilla se carga una vez sobre tablas vacías. Para repetir la instalación, usar otra base vacía.
4. Copiar [app/config.example.php](app/config.example.php) a `app/config.php` y completar DSN, usuario local y contraseña. La aplicación requiere SELECT, INSERT y UPDATE. La cuenta de instalación también necesita crear tablas y triggers. Git ignora el archivo real.
5. En Windows, desde PowerShell, enlazar solo la carpeta pública de la aplicación: `New-Item -ItemType Junction -Path C:\xampp\htdocs\preverix-d3 -Target C:\Preverix-Solo\app`. Adaptar la ruta si el repositorio está en otro lugar. Si el enlace ya existe, basta iniciar XAMPP.
6. Abrir [la ficha local](http://localhost/preverix-d3/). El menú permite crear/editar fichas, filtrar el directorio y registrar evidencia. Pulsar el nombre de un registro abre su historial.

La semilla contiene 26 afirmaciones distintas (27 filas con versiones), diez cargos, ocho personas ficticias y seis fuentes. Las acciones están pendientes. Véase la [bitácora y guía de demostración](docs/bitacora-dia3.md).

## Día 4 · Motor de IA

1. En una instalación nueva, importar database/schema.sql y seed.sql antes de [database/dia4.sql](database/dia4.sql). Sobre una base existente del Día 3, importar solo la migración. Se crean las tres fuentes simuladas del documento sin borrar el historial.
2. Copiar .env.example a .env en la raíz. Completar GEMINI_API_KEY y elegir un modelo Gemini con salida estructurada habilitado para la cuenta. El servidor PHP necesita acceso HTTPS saliente y certificados de confianza. Se puede indicar GEMINI_CA_FILE en .env.
3. Abrir **Extraer afirmaciones**. Cargar A, B y C por su código y procesar cada fuente. Para E4 volver a cargar A. El directorio permite inspeccionar la evidencia, los cargos y sus titulares. El prompt inicial conserva las reglas del equipo.
4. Para E5 seguir [la guía MCP](mcp/README.md). La configuración de VS Code se encuentra en .vscode/mcp.json. Para actualizar el informe después de las ingestas usar `.venv\Scripts\python mcp/informe.py`; revisar y completar cada veredicto antes del commit.
5. En este equipo, si se reinicia Windows, iniciar Apache desde XAMPP. La instancia aislada del Día 4 se inicia desde PowerShell con `Start-Process C:\xampp\mysql\bin\mysqld.exe -ArgumentList "--defaults-file=$env:LOCALAPPDATA\Preverix-D4\motor\my.ini","--bind-address=127.0.0.1","--port=3315" -WindowStyle Hidden`. La base original del puerto 3306 se conserva por separado.

[Registro del Día 4](docs/bitacora-dia4.md) · [Pruebas del motor](docs/pruebas-dia4.md)

## Día 5 · Ruta B

Importa database/dia5.sql después de schema.sql, seed.sql y dia4.sql. Mantén los permisos SELECT de la cuenta MCP y los permisos de la cuenta web en la base seleccionada.

En VS Code abre la carpeta del repositorio y activa el servidor preverix en .vscode/mcp.json. Adjunta prompts/estratega_v1.md como contexto del chat y habilita sus cuatro herramientas. Copia el JSON a Importar plan, pulsa Revisar propuesta y luego Aceptar plan. Abre Reporte R01 para imprimirlo como PDF.

Importa n8n/flujo_auditoria.json en n8n local. Configura GEMINI_API_KEY, GEMINI_MODEL y N8N_REPORT_TOKEN en el entorno del proceso de n8n. N8N_REPORT_TOKEN debe coincidir con el valor de .env. Habilita referencias a variables de entorno en expresiones en la instalación local de demostración y reinicia n8n. Ejecuta el flujo y comprueba el resultado en Informes de la aplicación.

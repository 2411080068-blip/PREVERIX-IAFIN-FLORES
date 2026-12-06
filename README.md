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

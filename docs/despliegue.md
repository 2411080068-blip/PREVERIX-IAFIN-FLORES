# Despliegue de PREVERIX v1.0

**Plataforma prevista:** InfinityFree, plan gratuito. **Estado de F4:** en preparación. Quedan pendientes la publicación y la comprobación desde otro equipo.

## Compatibilidad antes de importar

PREVERIX usa cuatro disparadores de base de datos para proteger el título original, las versiones, el historial y la validez del sujeto. El plan gratuito de InfinityFree impide crear disparadores MySQL. La importación del esquema actual puede detenerse después de crear parte de las tablas. Antes de importar en el hosting, se requiere una adaptación probada que preserve esos controles o un entorno compatible con el esquema original. [Esquema](../database/schema.sql) · [Migración del Día 4](../database/dia4.sql) · [Confirmación de InfinityFree](https://forum.infinityfree.com/t/how-to-allow-my-database-with-trigger/108931)

El MCP local usa una conexión MySQL de solo lectura. InfinityFree restringe el acceso a su base gratuita a PHP alojado en la cuenta y a su phpMyAdmin. Registrar en el video qué entorno usa cada componente si MCP y n8n siguen trabajando con la copia local. [Documentación de InfinityFree](https://forum.infinityfree.com/t/connecting-to-mysql-from-an-external-application/49339/1)

## Pasos previstos

1. Crear la cuenta de hosting y elegir un subdominio. Anotar la dirección HTTPS asignada. Las credenciales se guardan fuera de Git.
2. Resolver la compatibilidad de los disparadores y verificar las cuatro reglas sobre una base DEMO desechable. Conservar el esquema original del proyecto.
3. Crear la base desde el panel. En phpMyAdmin seleccionar esa base e importar la versión compatible y probada. El orden de referencia del proyecto es schema.sql, seed.sql, dia4.sql y dia5.sql. Para mostrar las ejecuciones y el plan del video, comprobar que los registros DEMO elegidos también estén en la copia pública.
4. Preparar una copia de publicación con los archivos públicos de app en htdocs. Adaptar la directiva local Require local únicamente en esa copia y mantener protegidos los archivos internos. Configurar config.php con el host, la base y el usuario asignados por el panel, con los permisos necesarios para la aplicación. Comprobar las rutas privadas de los prompts y la configuración de Gemini antes de habilitar el extractor. Mantener las claves y los volcados fuera del directorio público.
5. Abrir la URL HTTPS en incógnito desde otra computadora. Comprobar que cargan la ficha y el directorio, abrir un registro DEMO y verificar sus datos contra la copia prevista. Anotar el resultado y enlazar la URL en el acta y en Padlet.

## Registro de F4

- URL pública y fecha de verificación: pendientes.
- Importación y comprobación de los controles de integridad: pendientes.
- Cuenta web distinta de root y comprobación de permisos: pendientes.
- Equipo de verificación, pantallas comprobadas e incidencias: pendientes.

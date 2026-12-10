# Despliegue de PREVERIX v1.0

**Estado de F4:** preparación. La URL pública y la verificación externa siguen pendientes.

## Hosting previsto

Usar un servidor Linux con Apache, PHP 8 y MariaDB administrable. Dar preferencia al hosting del curso si permite crear disparadores. Como alternativa se propone una instancia Linux en Amazon Lightsail con ese entorno. Revisar el precio del plan y los créditos disponibles antes de contratarlo. [Guía de Lightsail para PHP](https://docs.aws.amazon.com/lightsail/latest/userguide/amazon-lightsail-tutorial-launching-and-configuring-lamp.html)

La base creada en InfinityFree quedó vacía. Su plan gratuito impide crear los cuatro disparadores del proyecto. La ruta con ngrok corresponde a 2/3 en la rúbrica. Para aspirar a 3/3 se comprobará una dirección pública funcional con datos DEMO, una cuenta web distinta de root y credenciales fuera de Git. [Restricción publicada por InfinityFree](https://forum.infinityfree.com/t/how-to-allow-my-database-with-trigger/108931)

## Publicación

1. Confirmar el acceso al servidor, la versión de MariaDB y el permiso TRIGGER de la cuenta de instalación. Reservar una dirección pública estable y configurar HTTPS.
2. Desplegar la revisión elegida de Git. Configurar la raíz pública de Apache en app/. Adaptar Require local en la copia publicada y conservar la restricción de acceso a config.php y base.php. Dejar .env, prompts, volcados y .git fuera de la raíz pública.
3. Crear una base vacía para DEMO. Con la cuenta de instalación, importar database/schema.sql, database/seed.sql, database/dia4.sql y database/dia5.sql, en ese orden. Para reproducir el video con ejecuciones y planes ya guardados, restaurar en su lugar una copia DEMO revisada con su esquema, datos y disparadores. Usar una sola de las dos rutas por base vacía.
4. Ejecutar SHOW TRIGGERS en la base publicada y comprobar estos cuatro nombres: titulo_literal, conservar_version, conservar_historial y validar_sujeto. El último se actualiza en dia4.sql. [Esquema](../database/schema.sql) · [Migración del Día 4](../database/dia4.sql)
5. Configurar app/config.php en el servidor con un usuario de aplicación limitado a la base DEMO. Verificar su identidad con SELECT CURRENT_USER() usando esa conexión y revisar SHOW GRANTS. Mantener la cuenta administrativa para instalación. Si se conecta MCP, utilizar su cuenta de lectura. Registrar dónde se ejecutan MCP y n8n para que quede claro qué datos se muestran.
6. Revisar el contenido que se va a publicar y el historial de secretos conforme al [registro de seguridad](seguridad.md). Mantener las credenciales reales de MariaDB y Gemini en la configuración privada del servidor.

## Evidencia que se registrará al ejecutar F4

Abrir la URL en incógnito desde otra computadora. Cargar la ficha, entrar al directorio y abrir el detalle de una evidencia DEMO para comprobar que PHP consulta la base publicada. Registrar aquí los resultados observados y enlazar la dirección en el [acta](acta-aceptacion.md) y en Padlet.

| Dato | Resultado |
|---|---|
| Proveedor, URL pública, fecha y revisión de Git desplegada | Pendiente de publicación |
| Base DEMO, versión de MariaDB y cuatro disparadores presentes | Pendiente de importación y consulta |
| Usuario efectivo de PHP, permisos y revisión de secretos de la versión publicada | Pendiente de verificación |
| Equipo externo, pantallas abiertas y registro DEMO consultado | Pendiente de prueba en incógnito |
| Incidencias y resultado final de F4 | Pendiente de prueba externa |

# Servidor MCP de PREVERIX

Seleccionar en VS Code la carpeta raíz del proyecto. Instalar Python 3.12 y ejecutar `py -3.12 -m venv .venv` y `.venv\Scripts\python -m pip install -r mcp/requirements.txt`. Copiar .env.example a .env y completar MCP_HOST, MCP_PORT, MCP_DATABASE, MCP_USER y MCP_PASSWORD. Crear el usuario con una contraseña local y conceder únicamente SELECT sobre la base de PREVERIX. El usuario de la web es distinto.

En VS Code abrir «MCP: List Servers», iniciar preverix y habilitar sus dos herramientas en el chat. Preguntar «Usa buscar_cargos: ¿qué cargos de la familia Contratos no tienen titular?» y después «Usa ver_afirmaciones con el código DEMO-C10». Un resultado vacío de la primera consulta es válido si no hay vacantes de contratos. Para E5 mostrar la llamada real en el chat, luego el error 1142 al ejecutar un INSERT usando la cuenta MCP. La base de esta instalación usa el puerto 3315.

Desde la terminal se puede repetir la comprobación independiente con `.venv\Scripts\python mcp/comprobar.py`. La contraseña se toma del .env y no se imprime.
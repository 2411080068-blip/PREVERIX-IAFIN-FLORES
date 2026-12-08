"""Prueba de integración con cliente MCP real por stdio y privilegios efectivos."""
import asyncio
import sys
from pathlib import Path
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client
from pymysql.err import OperationalError
from servidor import consultar

async def main():
    config = StdioServerParameters(command=sys.executable, args=[str(Path(__file__).with_name("servidor.py"))])
    async with stdio_client(config) as (reader, writer):
        async with ClientSession(reader, writer) as session:
            await session.initialize()
            for nombre, args in [("buscar_cargos", {"familia":"Contratos","solo_sin_titular":True}),
                                 ("ver_afirmaciones", {"codigo":"DEMO-C10"})]:
                result = await session.call_tool(nombre,args)
                assert not result.isError, result.content
                print(nombre, result.content)
    try:
        consultar("INSERT INTO persona(identificador,nombre,simulada) VALUES(%s,%s,1)",("DEMO-E5","Persona Ficticia E5"))
    except OperationalError as exc:
        if exc.args[0] != 1142:
            raise
        print("E5: INSERT denegado por permisos (1142)")
    else:
        raise RuntimeError("El usuario MCP tiene permisos de escritura")

if __name__ == "__main__":
    asyncio.run(main())

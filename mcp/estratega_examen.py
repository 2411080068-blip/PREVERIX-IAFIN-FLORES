"""Demostración del estratega R01 con Gemini y las herramientas MCP del proyecto."""
import asyncio
import json
import os
from pathlib import Path
import sys

import httpx
from dotenv import load_dotenv
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client

ROOT = Path(__file__).resolve().parents[1]
load_dotenv(ROOT / ".env")
MODEL = os.environ["GEMINI_MODEL"]
PROMPT = (ROOT / "prompts/estratega_v1.md").read_text(encoding="utf-8")
OUT = ROOT / "docs/examen-final"


def generate(contents, **options):
    url = f"https://generativelanguage.googleapis.com/v1beta/models/{MODEL}:generateContent"
    payload = {"systemInstruction": {"parts": [{"text": PROMPT}]}, "contents": contents, **options}
    response = httpx.post(url, headers={"x-goog-api-key": os.environ["GEMINI_API_KEY"]},
                          json=payload, timeout=65)
    response.raise_for_status()
    return response.json()["candidates"][0]["content"]


async def call(session, name, args):
    result = await session.call_tool(name, args)
    if result.isError:
        raise RuntimeError(f"Error MCP en {name}")
    print("MCP", name, args)
    return [json.loads(item.text) for item in result.content]


async def ask(session):
    question = input("Pregunta al estratega R01: ").strip()
    history = [{"role": "user", "parts": [{"text": question}]}]
    declarations = []
    for tool in (await session.list_tools()).tools:
        schema = tool.inputSchema
        declarations.append({"name": tool.name, "description": tool.description,
                             "parametersJsonSchema": schema})
    transcript = [f"# Estratega R01 · EXF-0068\n\nModelo {MODEL}. Sesión MCP por stdio.",
                  "## Usuario\n\n" + question]
    for _ in range(6):
        reply = generate(history, tools=[{"functionDeclarations": declarations}])
        history.append(reply)
        responses = []
        for part in reply["parts"]:
            if "text" in part and not part.get("thought"):
                print(part["text"])
                transcript.append("## Estratega\n\n" + part["text"])
            if "functionCall" in part:
                function = part["functionCall"]
                name, args = function["name"], function.get("args", {})
                data = await call(session, name, args)
                transcript.append(f"## MCP · {name}\n\n~~~json\n" +
                                  json.dumps({"argumentos": args, "resultado": data}, ensure_ascii=False, indent=2) + "\n~~~")
                responses.append({"functionResponse": {"name": name, "response": {"result": data}}})
        if not responses:
            if "--guardar" in sys.argv:
                with (OUT / "agente.md").open("x", encoding="utf-8") as file:
                    file.write("\n\n".join(transcript) + "\n")
            return
        history.append({"role": "user", "parts": responses})
    raise RuntimeError("Se alcanzó el límite de consultas")


async def plan(session):
    ficha = (await call(session, "ver_expediente", {}))[0]
    mapa = (await call(session, "ver_vacios", {}))[0]
    datos = {"expediente": ficha, "mapa": mapa}
    for codigo in ["DEMO-P-07", "DEMO-P-11", "DEMO-C-EXF-0068-O1"]:
        datos[codigo] = await call(session, "ver_afirmaciones", {"codigo": codigo})
    print("Celdas con vacíos:", [v["celda"] for v in mapa["vacios"]])
    request = """EXF-0068. Genera el plan R01 con estas consultas MCP y la fuente DEMO-F-EXF-0068.
Usa seis pasos, uno por hito en orden. cargo_o_canal debe copiar literalmente el canal oficial.
La confianza corresponde al canal citado. Indica qué verificar sobre O3 y el vínculo hasta 2024
sin citar como vigente una afirmación histórica. En vacios_que_limitan_el_plan devuelve una lista
de cadenas con el formato familia / nivel para cada vacío del auditor. Usa los campos exactos del prompt.
"""
    if "--revision" in sys.argv:
        request += """Corrige la propuesta anterior. El validador rechazó AF-57 por histórica.
Cita solo fuentes vigentes del canal en afirmaciones_citadas. Usa las demás como contexto para
explicar qué falta verificar. Describe cada paso como verificación y usa es_verificacion=true.
En Interlocutor explica el límite de 2024 y el carácter incierto de O3. No presupongas que el portal
incluye una categoría FRP o que ya existe una RFQ.
"""
    message = request + json.dumps(datos, ensure_ascii=False)
    reply = generate([{"role": "user", "parts": [{"text": message}]}],
                     generationConfig={"responseMimeType": "application/json", "temperature": 0})
    raw = "".join(p.get("text", "") for p in reply["parts"] if not p.get("thought"))
    result = json.loads(raw)
    print(json.dumps(result, ensure_ascii=False, indent=2))
    if "--guardar" in sys.argv:
        filename = "plan_r01_revisado.json" if "--revision" in sys.argv else "plan_r01.json"
        with (OUT / filename).open("x", encoding="utf-8") as file:
            file.write(raw)


async def main():
    server = StdioServerParameters(command=sys.executable, args=[str(ROOT / "mcp/servidor.py")])
    async with stdio_client(server) as (reader, writer):
        async with ClientSession(reader, writer) as session:
            await session.initialize()
            if "--plan" in sys.argv:
                await plan(session)
            else:
                await ask(session)


if __name__ == "__main__":
    asyncio.run(main())

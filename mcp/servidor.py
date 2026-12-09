"""Herramientas MCP de lectura para las evidencias de PREVERIX."""
import json
import os
import subprocess
from pathlib import Path
from dotenv import load_dotenv
from mcp.server.fastmcp import FastMCP
import pymysql

load_dotenv(Path(__file__).resolve().parents[1] / ".env")
mcp = FastMCP("PREVERIX")

def consultar(sql, parametros):
    usuario = os.environ["MCP_USER"]
    if usuario.lower() == "root":
        raise RuntimeError("Se requiere la cuenta de solo lectura")
    with pymysql.connect(host=os.environ["MCP_HOST"], port=int(os.environ["MCP_PORT"]),
                         user=usuario, password=os.environ["MCP_PASSWORD"], database=os.environ["MCP_DATABASE"],
                         charset="utf8mb4", cursorclass=pymysql.cursors.DictCursor) as conexion:
        with conexion.cursor() as cursor:
            cursor.execute(sql, parametros)
            return list(cursor.fetchall())

@mcp.tool()
def buscar_cargos(familia: str = "", nivel: str = "", solo_sin_titular: bool = False) -> list[dict]:
    """Busca cargos por familia, nivel y ausencia de titular actual. Devuelve su evidencia."""
    return consultar("""
        SELECT c.codigo,c.titulo_original,c.traduccion,c.familia,c.nivel,c.simulado,
               COALESCE(GROUP_CONCAT(DISTINCT a.evidencia),'Sin evidencia de título') estado
        FROM cargo c LEFT JOIN afirmacion a ON a.sujeto=CONCAT('cargo-',c.id)
             AND a.historico=0 AND a.atributo IN ('titulo','Título original')
        WHERE (%s='' OR c.familia=%s) AND (%s='' OR c.nivel=%s)
          AND (%s=0 OR NOT EXISTS(SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id AND v.fin IS NULL))
        GROUP BY c.id,c.codigo,c.titulo_original,c.traduccion,c.familia,c.nivel,c.simulado ORDER BY c.codigo
    """,(familia,familia,nivel,nivel,solo_sin_titular))

@mcp.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Devuelve afirmaciones, evidencia, vigencia, fuente y fechas por código de cargo o persona."""
    return consultar("""
        SELECT CONCAT('AF-',a.id) codigo,a.atributo,a.valor,f.simulada simulado,a.evidencia estado,a.vigencia,a.version,a.historico,
               f.codigo fuente,f.referencia,f.fecha_dato,CAST(f.fecha_consulta AS CHAR) fecha_consulta
        FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
        JOIN (SELECT CONCAT('cargo-',id) sujeto FROM cargo WHERE codigo=%s
              UNION ALL SELECT CONCAT('persona-',id) FROM persona WHERE identificador=%s) s
             ON s.sujeto=a.sujeto ORDER BY a.serie,a.version
    """,(codigo,codigo))

@mcp.tool()
def ver_vacios() -> dict:
    """Devuelve las nueve celdas, sus estados, motivos y tareas desde el auditor PHP."""
    ejecutable = os.environ.get("PREVERIX_PHP", "C:/xampp/php/php.exe")
    salida = subprocess.run([ejecutable, str(Path(__file__).with_name("auditoria.php"))],
                            stdin=subprocess.DEVNULL, check=True, capture_output=True, encoding="utf-8", timeout=15)
    return json.loads(salida.stdout)


@mcp.tool()
def ver_expediente() -> dict:
    """Lee la ficha R01, sus seis acciones y los canales oficiales respaldados por afirmaciones."""
    ficha = consultar("""SELECT e.id,o.nombre_comercial cliente,e.oferta,e.ruta,e.objetivo,e.hito
        FROM expediente e JOIN organizacion o ON o.id=e.organizacion_id WHERE e.id=%s""", (1,))[0]
    ficha["acciones"] = consultar("SELECT paso,estado FROM accion WHERE expediente_id=%s ORDER BY id", (1,))
    ficha["canales_oficiales"] = consultar("""SELECT CONCAT('AF-',a.id) codigo,a.valor canal,a.evidencia estado,
        a.vigencia,f.codigo fuente,f.simulada simulado
        FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
        WHERE a.historico=0 AND a.vigencia='Vigente con evidencia'
          AND a.atributo='canal' AND a.evidencia='Confirmado por el cliente'
          AND a.sujeto IN (SELECT CONCAT('organizacion-',id) FROM organizacion WHERE id=(SELECT organizacion_id FROM expediente WHERE expediente.id=1) OR codigo_demo='DEMO-ORG-D4')
        ORDER BY f.simulada,a.id""", ())
    return ficha

if __name__ == "__main__":
    mcp.run(transport="stdio")

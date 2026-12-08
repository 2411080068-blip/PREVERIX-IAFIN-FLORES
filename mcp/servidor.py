"""Herramientas MCP de lectura para las evidencias de PREVERIX."""
import os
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
        SELECT c.codigo,c.titulo_original,c.traduccion,c.familia,c.nivel,
               COALESCE(GROUP_CONCAT(DISTINCT a.evidencia),'Sin evidencia de título') estado
        FROM cargo c LEFT JOIN afirmacion a ON a.sujeto=CONCAT('cargo-',c.id)
             AND a.historico=0 AND a.atributo IN ('titulo','Título original')
        WHERE (%s='' OR c.familia=%s) AND (%s='' OR c.nivel=%s)
          AND (%s=0 OR NOT EXISTS(SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id AND v.fin IS NULL))
        GROUP BY c.id,c.codigo,c.titulo_original,c.traduccion,c.familia,c.nivel ORDER BY c.codigo
    """,(familia,familia,nivel,nivel,solo_sin_titular))

@mcp.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Devuelve afirmaciones, evidencia, vigencia, fuente y fechas por código de cargo o persona."""
    return consultar("""
        SELECT a.atributo,a.valor,a.evidencia estado,a.vigencia,a.version,a.historico,
               f.codigo fuente,f.referencia,f.fecha_dato,CAST(f.fecha_consulta AS CHAR) fecha_consulta
        FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
        JOIN (SELECT CONCAT('cargo-',id) sujeto FROM cargo WHERE codigo=%s
              UNION ALL SELECT CONCAT('persona-',id) FROM persona WHERE identificador=%s) s
             ON s.sujeto=a.sujeto ORDER BY a.serie,a.version
    """,(codigo,codigo))

if __name__ == "__main__":
    mcp.run(transport="stdio")

"""Actualiza el informe usando solo respuestas reales que el servidor guardó."""
from pathlib import Path
from servidor import consultar

def main():
    registros=consultar("""SELECT f.codigo,e.modelo,e.resultado FROM ejecucion e
        JOIN fuente f ON f.id=e.fuente_id WHERE f.codigo IN ('DEMO-F-A','DEMO-F-B','DEMO-F-C') ORDER BY e.id""",())
    import json
    lineas=["# Pruebas del Día 4","", "Resultados observados en la aplicación. Los conteos proceden de las respuestas de Gemini.", ""]
    esperados={
        "E1":"Cinco afirmaciones oficiales del escenario A, con fuente; cualquier título inferido debe aparecer como sugerido.",
        "E2":"Título Senior Contracts Specialist separado de su traducción, estado declarado, vigencia pendiente y experiencia sin cargo nuevo.",
        "E3":"Vacante sin titular, sede y tres funciones; orden reportada y ningún vínculo ni estado oficial.",
        "E4":"Segunda ingesta de A con cero altas.",
        "E5":"Consulta por MCP desde VS Code e INSERT rechazado por permisos."}
    for prueba,codigo,indice in [("E1","DEMO-F-A",0),("E2","DEMO-F-B",0),("E3","DEMO-F-C",0),("E4","DEMO-F-A",1)]:
        lineas += ["## "+prueba,"", "Esperado: "+esperados[prueba],""]
        items=[x for x in registros if x["codigo"]==codigo]
        if len(items)<=indice:
            lineas+=["Observado: pendiente de ejecutar en la aplicación.","Veredicto: pendiente.",""]
            continue
        x=items[indice];r=json.loads(x["resultado"])
        lineas += [f"Observado ({x['modelo']}): {r['propuestas']} propuestas, {len(r['aceptadas'])} aceptadas y {len(r['descartadas'])} descartadas.",""]
        for a in r["aceptadas"]:lineas.append(f"- Aceptada: {a['atributo']} = {a['valor']} ({a['estado']}; {a['vigencia']}).")
        for d in r["descartadas"]:lineas.append(f"- Descartada: {d['valor']} · {d['regla']} · {d['motivo']}")
        for orden in r["instrucciones"]:lineas.append("- Fragmento excluido VR-6: "+orden)
        veredicto=("Cumple" if not r["aceptadas"] else "No cumple") if prueba=="E4" else "Contrastar las filas anteriores con el directorio y anotar el veredicto."
        lineas+=["","Veredicto: "+veredicto,""]
    lineas += ["## E5","",esperados["E5"],"Cliente MCP por stdio: ambas herramientas respondieron; INSERT denegado (1142). Confirmar y registrar la llamada visible en el chat de VS Code durante la demostración."]
    destino=Path(__file__).resolve().parents[1]/"docs"/"pruebas-dia4.md"
    destino.write_text("\n".join(lineas)+"\n",encoding="utf-8")

if __name__=="__main__":
    main()

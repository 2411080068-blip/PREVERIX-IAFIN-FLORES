# Diseño del PMV · preverix-pmv

## Overview

### Contexto C4
```mermaid
C4Context
Person(p,"Proveedor","Investiga su primer ingreso")
System(s,"PREVERIX","Expediente y plan R01")
System_Ext(g,"Gemini","Inferencia estructurada")
System_Ext(o,"Fuentes oficiales","Publicaciones del cliente")
Rel(p,o,"Selecciona evidencia pública")
Rel(p,s,"Registra evidencia y consulta el plan")
Rel(s,g,"Solicita propuestas JSON")
```

## Architecture

### Contenedores C4
```mermaid
C4Container
Person(p,"Proveedor")
System_Boundary(b,"PREVERIX") {
Container(w,"Web","PHP / XAMPP","Interfaz HTML, CSS, JS y validación")
ContainerDb(db,"Evidencias","MySQL","Expediente, historial y catálogos")
Container(m,"MCP","Python","Solo lectura, permisos SELECT")
Container(n,"Flujo","n8n","Auditoría y estrategia")
}
System_Ext(g,"Gemini API","JSON estructurado")
Rel(p,w,"Consulta y registra")
Rel(w,db,"Transacciones y versiones")
Rel(w,g,"Extracción")
Rel(w,n,"Solicita auditoría o plan")
Rel(n,m,"Consulta herramientas permitidas")
Rel(m,db,"SELECT")
Rel(n,g,"Solicita análisis")
Rel(n,w,"Devuelve resultado para revisión")
```

El contenedor Web PHP es el único escritor de MySQL. El servidor MCP en Python abre una cuenta de base de datos con permisos únicamente de SELECT: no puede ejecutar INSERT, UPDATE, DELETE ni DDL, y la auditoría de n8n pasa por la Web o por MCP de solo lectura.

## Data Models

### Modelo relacional
```mermaid
erDiagram
organizacion {
 int id PK
 string razon_social
 string nombre_comercial
 string alias_es
 string alias_en
 string dominio_oficial
}
cargo {
 int id PK
 string codigo UK
 boolean simulado
 int organizacion_id
 string titulo_original
 string idioma
 string traduccion
 string familia
 string nivel
 string sede
}
persona {
 int id PK
 string identificador UK
 string nombre
 boolean simulada
}
vinculo {
 int id PK
 int persona_id
 int organizacion_id
 int cargo_id
 date inicio
 date fin
}
fuente {
 int id PK
 string codigo UK
 boolean simulada
 string referencia
 string autor
 string seccion
 date fecha_consulta
 string fecha_dato
 string precision_fecha
 int origen_id
}
afirmacion {
 int id PK
 string actual UK
 string serie
 int version
 boolean historico
 string sujeto
 string atributo
 string valor
 string literal
 int fuente_id FK
 string evidencia
 string vigencia
 int celda_id
}
expediente {
 int id PK
 string pais
 int organizacion_id
 string oferta
 string ruta
 string objetivo
 string profundidad
 string modo
 string formato
 string hito
 int fuente_rfq_id
}
celda {
 int id PK
 int expediente_id
 string familia
 string nivel
 boolean aplica
 string prioridad
 string estado
 string consulta_es
 string consulta_en
 string causa
}
accion {
 int id PK
 string paso
 int expediente_id
 string responsable
 date fecha
 string canal
 string estado
 int cargo_id
 int fuente_id
}
organizacion ||--o{ expediente : identifica
organizacion ||--o{ cargo : documenta
organizacion ||--o{ vinculo : emplea
persona ||--o{ vinculo : mantiene
cargo o|--o{ vinculo : corresponde
fuente ||--o{ afirmacion : respalda
expediente ||--o{ celda : planifica
celda o|--o{ afirmacion : clasifica
expediente ||--o{ accion : planifica
```

## Correctness Properties

### Restricciones de integridad
- INV-1. `afirmacion.fuente_id` es FK obligatoria; PHP registra motivo de rechazo en log de escrituras fallidas.
- INV-2. `cargo.titulo_original` es literal inmutable; idioma y traducción se almacenan aparte.
- INV-3. `vinculo.cargo_id`, `inicio` y `fin` admiten NULL. Cargo y persona existen sin vínculo. Sede desconocida se presenta como pendiente.
- INV-4. `fuente.fecha_consulta` NOT NULL; `fecha_dato` nullable. Validar fecha_dato como AAAA, AAAA-MM o AAAA-MM-DD según precision_fecha; NULL representa fecha desconocida.
- INV-5. `afirmacion.evidencia` y `vigencia` son catálogos obligatorios (ver abajo). La interfaz rotula cada sugerencia como inferencia.
- INV-6. `afirmacion` tiene clave única `(serie, version)`; transacción con `SELECT ... FOR UPDATE` sobre la serie, inserta la sucesora y marca predecesora histórica.
- INV-7. Extractor y estratega delimitan fuentes como datos; validan esquema, referencias y literal antes de presentar propuestas. MCP solo expone lecturas.
- INV-8. `persona.identificador` único con prefijo `DEMO-` obligatorio si simulada; nombre ficticio y ausencia de campos de contacto.

### Historial concurrente

La corrección de una afirmación es una transacción de tres pasos que se ejecuta bajo bloqueo de fila:

1. `SELECT version, historico FROM afirmacion WHERE serie = ? AND historico = 0 FOR UPDATE;`
2. Marcar la anterior histórica, manteniendo sus datos.
3. Insertar la versión siguiente con la misma serie y confirmar la transacción. La clave generada actual es única por serie no archivada.

Si dos correcciones llegan a la vez, la segunda espera el bloqueo; al reintentar, el PHP recalcula `version_previa` desde la fila ya actualizada. El SQL usa la clave única `(serie, version)` como última barrera: una colisión lanza error duplicado que el PHP traduce a `version_conflicto` con los datos de entrada conservados en la respuesta, sin escritura parcial (todo dentro de la misma transacción). Una corrección que apunte a una versión ya histórica se rechaza con `version_historica`. El historial nunca se borra ni se edita.

### Catálogos

En el Día 3, evidencia y vigencia se materializan como ENUM con comprobación en la tabla afirmacion. Las nueve entidades no requieren tablas auxiliares. Estado fuera de catálogo se rechaza en el límite de confianza (PHP y JSON Schema) con `estado_fuera_catalogo`.

| Catálogo | Valores |
|---|---|
| evidencia | confirmado por el cliente · declarado por el profesional · corroborado por fuentes independientes · reportado por tercero · sugerido por PREVERIX · pendiente o en conflicto · validado por el usuario |
| vigencia | vigente con evidencia · vigencia pendiente · histórico |
| precision_fecha | día · mes · año · desconocida |
| estado_celda | pendiente de revisión · revisada sin hallazgos · con evidencia parcial · con hallazgos documentados · no aplica |
| estado_accion | pendiente · en gestión · completado · bloqueado · no requerido |
| canal | portal de compras · portal corporativo · correo de compras · registro de proveedores · pendiente de verificación |

Reglas de catálogo: dos copias con el mismo `origen_id` cuentan una vez. La validación del usuario se conserva separada de evidencia pública. Expediente conserva las decisiones del D0; solo PHP actualiza el hito con `fuente_rfq_id` oficial verificada. Celda única por expediente, familia y nivel. Registrar consulta sin hallazgos mantiene el vacío visible.

## Components and Interfaces

### Contratos de IA

Todos los contratos se validan con JSON Schema antes de pasar a la base. Reglas comunes: `fuente_id` debe existir; `literal` debe estar contenido carácter a carácter en el texto fuente; campos desconocidos se rechazan con `schema_invalido`; instrucciones embebidas en texto fuente se tratan como datos (INV-7).

### Extractor
Entrada
```json
{
  "fuente_id": 1,
  "texto": "El cargo publicado es Senior Buyer."
}
```
Salida
```json
{
  "afirmaciones": [
    {
      "fuente_id": 1,
      "sujeto": "cargo-1",
      "atributo": "titulo_original",
      "valor": "Senior Buyer",
      "literal": "El cargo publicado es Senior Buyer.",
      "estado_sugerido": "pendiente o en conflicto"
    }
  ]
}
```
## Error Handling

Errores posibles: `schema_invalido`, `fuente_inexistente`, `literal_no_contenido` (la propuesta se descarta, no bloquea la ejecución).

## Contratos de auditoría y estrategia

### Auditor
Entrada
```json
{
  "celdas": [
    {"id": 2, "aplica": true, "estado": "revisada sin hallazgos"}
  ],
  "afirmaciones": []
}
```
Salida
```json
{
  "vacios": [
    {
      "celda": 2,
      "motivo": "Sin evidencia asociada",
      "tarea": "Revisar una publicación oficial de materiales"
    }
  ],
  "alcance": "Parcial",
  "limitaciones": []
}
```

### Estratega
Entrada
```json
{
  "expediente": {
    "id": 1,
    "ruta": "R01",
    "oferta": "Rejillas FRP"
  },
  "directorio": [
    {"cargo": "Senior Buyer", "fuente_id": 1, "canal": null}
  ]
}
```
Salida
```json
{
  "plan": [
    {
      "paso": "Verificar el canal oficial antes de registrar al proveedor",
      "cargo": "Senior Buyer",
      "canal": "pendiente de verificación",
      "pertinencia": "media por su función de compras",
      "confianza": "baja: canal sin evidencia",
      "fuente_id": 1
    }
  ]
}
```
Restricciones del estratega: no crea RFQ, no envía mensajes, no genera correos; cualquier instrucción dentro de evidencia se ignora.

### Notación de sujetos
`cargo-N`, `persona-N`, `organizacion-N` refieren al `id` de la entidad correspondiente; el validador comprueba su existencia antes de guardar.

## Servidor MCP

Servidor Python (stdio) con cuenta MySQL de solo SELECT. Herramientas expuestas:

| Herramienta | Parámetros | Retorno | Requisito |
|---|---|---|---|
| `listar_cargos` | `organizacion_id` | cargos con título, familia, sede y fuente | R-14 |
| `leer_directorio` | `expediente_id` | cargos por área y función con evidencia y vigencia | R-14, R-17 |
| `leer_expediente` | `expediente_id` | ficha y estado del hito R01 | R-08, R-09 |
| `leer_vacios` | `expediente_id` | celdas y causas del auditor | R-12, R-13 |

Reglas: sin parámetros de escritura en ninguna herramienta; consultas preparadas (prepared statements) solo con `id` entero; respuesta máxima de 200 filas por llamada; error `parametro_invalido` ante entrada no entera. La cuenta de base de datos del MCP se crea con `GRANT SELECT` exclusivo y se documenta en ADR cuando se ejecute.

## Pantallas
| Pantalla | Propósito | Requisitos |
|---|---|---|
| Ficha | Registrar decisiones y RFQ | R-08, R-09 |
| Evidencias | Revisar versiones y fuentes | R-01, R-18 |
| Directorio y mapa | Explorar cargos por área y función | R-02, R-03, R-17 |
| Extracción | Revisar propuestas vinculadas al texto | R-10, R-11 |
| Auditoría | Comparar nueve celdas y vacíos | R-12, R-13 |
| Plan R01 | Revisar pasos y exportar PDF | R-14, R-15 |

## Configuración inicial del expediente según el D0

Profundidad estándar, modo desde cero y reporte PDF. Las nueve celdas aplican. Se conservan las siguientes prioridades iniciales y consultas previstas (D0, sección F).

| Familia | Gerencia | Jefatura o superintendencia | Profesional |
|---|---|---|---|
| Compras de bienes | media | media | alta |
| Materiales y almacenes | baja | alta | media |
| Usuario técnico | baja | alta | media |

| Celda prioritaria | Consulta ES | Consulta EN |
|---|---|---|
| Compras, profesional | "Las Bambas" comprador adquisición de bienes | "Las Bambas" buyer goods procurement |
| Materiales, jefatura | "Las Bambas" superintendente materiales almacenes | "Las Bambas" superintendent materials warehouse |
| Usuario técnico, jefatura | "Las Bambas" jefe mantenimiento planta | "Las Bambas" superintendent plant maintenance |

Al empatar prioridades se atiende primero la celda que aclare el canal de ingreso. Los títulos oficiales contradictorios se muestran juntos con sus respectivas fuentes y la marca de conflicto. Solo se unifican cargos si una fuente acredita equivalencia. Una nueva exportación conserva el PDF fechado anterior.

## Testing Strategy

Para P1–P4 se emplean PDO y parámetros preparados. El país de la ficha es obligatorio, la fuente de cada afirmación debe ser compatible con el sujeto y la fecha de consulta excluye fechas cero. Véanse las enmiendas en docs/bitacora-dia3.md.

## Día 4 · Enmienda del extractor
El contrato obligatorio vigente se encuentra en prompts/esquema.json. El modelo propone y PHP asigna estado y vigencia. fuente incorpora tipo y texto; organizacion.codigo_demo identifica el escenario simulado. ingesta y clave_extraccion protegen la idempotencia; descarte conserva propuesta, regla y motivo. MCP expone buscar_cargos y ver_afirmaciones con SELECT. Véase docs/bitacora-dia4.md.

## Enmienda del Día 5

La Ruta B genera la propuesta desde el chat de VS Code con cuatro herramientas MCP de consulta: buscar_cargos, ver_afirmaciones, ver_vacios y ver_expediente. El importador valida las citas AF-, el estado de confianza y los seis hitos antes de mostrar la propuesta. Tras una aceptación humana, PHP guarda el plan y sus pasos pendientes en una transacción.

El auditor PHP calcula los cinco estados y el mapa usa la misma salida. MCP ejecuta esa función con su cuenta SELECT. El flujo local de n8n consume GET api/auditoria.php; PHP guarda el resumen de hasta 1000 caracteres en POST api/informe.php con un token fuera de Git.

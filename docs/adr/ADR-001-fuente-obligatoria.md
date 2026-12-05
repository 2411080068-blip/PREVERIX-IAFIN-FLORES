# ADR-001 · fuente-obligatoria

## Contexto
Sin fuente, un dato podría aparecer como verificable en el directorio.

## Decisión
Aplicar INV-1 en PHP y en MySQL mediante FK NOT NULL. PHP devuelve el motivo y registra el rechazo.

## Alternativas descartadas
Solo PHP permite escrituras inválidas por otra ruta. Solo la FK devuelve un error poco claro al proveedor.

## Consecuencias
Una fuente debe existir antes del dato. Los reintentos no deben generar afirmaciones tras un rechazo.

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO organizacion (id,razon_social,nombre_comercial,alias_es,alias_en,dominio_oficial) VALUES
(1, 'Minera Las Bambas S.A.', 'Las Bambas', 'Las Bambas', 'Las Bambas', 'lasbambas.com');

INSERT INTO fuente (id,codigo,simulada,referencia,autor,seccion,fecha_consulta,fecha_dato,precision_fecha,origen_id) VALUES
(1, 'OF-1', 0, 'https://www.lasbambas.com/politica-de-cookies', 'Minera Las Bambas S.A.', 'Política de Cookies', '2026-12-06', NULL, 'desconocida', 1),
(2, 'OF-2', 0, 'https://www.mmg.com/operations/las-bambas/', 'MMG', 'Overview', '2026-12-06', NULL, 'desconocida', 2),
(3, 'OF-3', 0, 'https://www.mmg.com/investors/news-centre/commercial-production-achieved-at-las-bambas-d60/', 'MMG', 'Commercial production', '2026-12-06', NULL, 'desconocida', 3),
(4, 'DEMO-F4', 1, 'Ficha simulada 4', 'Laboratorio PREVERIX', 'Directorio ficticio', '2026-12-06', NULL, 'desconocida', 4),
(5, 'DEMO-F5', 1, 'Ficha simulada 5', 'Laboratorio PREVERIX', 'Directorio ficticio', '2026-12-06', NULL, 'desconocida', 5),
(6, 'DEMO-F6', 1, 'Ficha simulada 6', 'Laboratorio PREVERIX', 'Directorio ficticio', '2026-12-06', NULL, 'desconocida', 6);

INSERT INTO cargo (id,organizacion_id,codigo,simulado,titulo_original,idioma,traduccion,familia,nivel) VALUES
(1, 1, 'DEMO-C1', 1, 'Purchasing Manager', 'en', 'Gerente de compras', 'Compras de bienes', 'Gerencia'),
(2, 1, 'DEMO-C2', 1, 'Jefatura de compras', 'es', NULL, 'Compras de bienes', 'Jefatura o superintendencia'),
(3, 1, 'DEMO-C3', 1, 'Comprador de bienes', 'es', NULL, 'Compras de bienes', 'Profesional'),
(4, 1, 'DEMO-C4', 1, 'Gerencia de materiales', 'es', NULL, 'Materiales y almacenes', 'Gerencia'),
(5, 1, 'DEMO-C5', 1, 'Warehouse Superintendent', 'en', 'Superintendente de almacén', 'Materiales y almacenes', 'Jefatura o superintendencia'),
(6, 1, 'DEMO-C6', 1, 'Analista de almacén', 'es', NULL, 'Materiales y almacenes', 'Profesional'),
(7, 1, 'DEMO-C7', 1, 'Gerencia de mantenimiento', 'es', NULL, 'Usuario técnico', 'Gerencia'),
(8, 1, 'DEMO-C8', 1, 'Jefatura de planta', 'es', NULL, 'Usuario técnico', 'Jefatura o superintendencia'),
(9, 1, 'DEMO-C9', 1, 'Especialista de mantenimiento', 'es', NULL, 'Usuario técnico', 'Profesional'),
(10, 1, 'DEMO-C10', 1, 'Senior Buyer', 'en', 'Comprador sénior', 'Compras de bienes', 'Profesional');

INSERT INTO persona (id,identificador,nombre,simulada) VALUES
(1, 'DEMO-P1', 'Persona Ficticia Alfa', 1),
(2, 'DEMO-P2', 'Persona Ficticia Beta', 1),
(3, 'DEMO-P3', 'Persona Ficticia Gamma', 1),
(4, 'DEMO-P4', 'Persona Ficticia Delta', 1),
(5, 'DEMO-P5', 'Persona Ficticia Épsilon', 1),
(6, 'DEMO-P6', 'Persona Ficticia Zeta', 1),
(7, 'DEMO-P7', 'Persona Ficticia Eta', 1),
(8, 'DEMO-P8', 'Persona Ficticia Theta', 1);

INSERT INTO vinculo (organizacion_id,persona_id,cargo_id) VALUES
(1, 1, 1),
(1, 2, 2),
(1, 3, 3),
(1, 4, 4),
(1, 5, 5),
(1, 6, 6),
(1, 7, NULL),
(1, 8, NULL);

INSERT INTO expediente (id,organizacion_id,pais,oferta,objetivo) VALUES
(1, 1, 'Perú', 'Rejillas, plataformas y tuberías FRP/PRFV', 'Identificar un canal pertinente y recibir la primera RFQ oficial.');

INSERT INTO celda (expediente_id,familia,nivel,aplica,prioridad,estado,consulta_es,consulta_en) VALUES
(1, 'Compras de bienes', 'Gerencia', 1, 'Media', 'Pendiente de revisión', NULL, NULL),
(1, 'Compras de bienes', 'Jefatura o superintendencia', 1, 'Media', 'Pendiente de revisión', NULL, NULL),
(1, 'Compras de bienes', 'Profesional', 1, 'Alta', 'Pendiente de revisión', '"Las Bambas" comprador adquisición de bienes', '"Las Bambas" buyer goods procurement'),
(1, 'Materiales y almacenes', 'Gerencia', 1, 'Baja', 'Pendiente de revisión', NULL, NULL),
(1, 'Materiales y almacenes', 'Jefatura o superintendencia', 1, 'Alta', 'Pendiente de revisión', '"Las Bambas" superintendente materiales almacenes', '"Las Bambas" superintendent materials warehouse'),
(1, 'Materiales y almacenes', 'Profesional', 1, 'Media', 'Pendiente de revisión', NULL, NULL),
(1, 'Usuario técnico', 'Gerencia', 1, 'Baja', 'Pendiente de revisión', NULL, NULL),
(1, 'Usuario técnico', 'Jefatura o superintendencia', 1, 'Alta', 'Pendiente de revisión', '"Las Bambas" jefe mantenimiento planta', '"Las Bambas" superintendent plant maintenance'),
(1, 'Usuario técnico', 'Profesional', 1, 'Media', 'Pendiente de revisión', NULL, NULL);

INSERT INTO accion (expediente_id,paso,estado) VALUES
(1, 'Registro', 'Pendiente'),
(1, 'Categoría', 'Pendiente'),
(1, 'Interlocutor', 'Pendiente'),
(1, 'Presentación', 'Pendiente'),
(1, 'Evaluación', 'Pendiente'),
(1, 'Solicitud de cotización', 'Pendiente');

INSERT INTO afirmacion (serie,version,historico,sujeto,atributo,valor,literal,fuente_id,evidencia,vigencia) VALUES
('S-1', 1, 0, 'organizacion-1', 'Razón social', 'Minera Las Bambas S.A.', 'Minera Las Bambas S.A.', 1, 'Confirmado por el cliente', 'Vigente con evidencia'),
('S-2', 1, 0, 'organizacion-1', 'Región', 'Apurímac', 'Apurímac Region of Peru', 2, 'Confirmado por el cliente', 'Vigente con evidencia'),
('S-3', 1, 0, 'organizacion-1', 'Inicio de producción comercial', '1 de julio de 2016', '1 July 2016', 3, 'Confirmado por el cliente', 'Histórico'),
('S-4', 1, 0, 'cargo-1', 'Título original', 'Purchasing Manager', 'Purchasing Manager', 4, 'Declarado por el profesional', 'Vigente con evidencia'),
('S-5', 1, 0, 'cargo-2', 'Título original', 'Jefatura de compras', 'Jefatura de compras', 5, 'Corroborado por fuentes independientes', 'Vigencia pendiente'),
('S-6', 1, 0, 'cargo-3', 'Título original', 'Comprador de bienes', 'Comprador de bienes', 6, 'Reportado por tercero', 'Vigente con evidencia'),
('S-7', 1, 0, 'cargo-4', 'Título original', 'Gerencia de materiales', 'Gerencia de materiales', 4, 'Pendiente o en conflicto', 'Vigencia pendiente'),
('S-8', 1, 0, 'cargo-5', 'Título original', 'Warehouse Superintendent', 'Warehouse Superintendent', 5, 'Validado por el usuario', 'Vigente con evidencia'),
('S-9', 1, 0, 'cargo-6', 'Título original', 'Analista de almacén', 'Analista de almacén', 6, 'Declarado por el profesional', 'Vigencia pendiente'),
('S-10', 1, 0, 'cargo-7', 'Título original', 'Gerencia de mantenimiento', 'Gerencia de mantenimiento', 4, 'Corroborado por fuentes independientes', 'Vigente con evidencia'),
('S-11', 1, 0, 'cargo-8', 'Título original', 'Jefatura de planta', 'Jefatura de planta', 5, 'Reportado por tercero', 'Vigencia pendiente'),
('S-12', 1, 0, 'cargo-9', 'Título original', 'Especialista de mantenimiento', 'Especialista de mantenimiento', 6, 'Pendiente o en conflicto', 'Vigente con evidencia'),
('S-13', 1, 0, 'cargo-10', 'Título original', 'Senior Buyer', 'Senior Buyer', 4, 'Validado por el usuario', 'Vigencia pendiente'),
('S-14', 1, 0, 'persona-1', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 5, 'Validado por el usuario', 'Vigencia pendiente'),
('S-15', 1, 0, 'persona-2', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 6, 'Validado por el usuario', 'Vigencia pendiente'),
('S-16', 1, 0, 'persona-3', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 4, 'Validado por el usuario', 'Vigencia pendiente'),
('S-17', 1, 0, 'persona-4', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 5, 'Validado por el usuario', 'Vigencia pendiente'),
('S-18', 1, 0, 'persona-5', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 6, 'Validado por el usuario', 'Vigencia pendiente'),
('S-19', 1, 0, 'persona-6', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 4, 'Validado por el usuario', 'Vigencia pendiente'),
('S-20', 1, 0, 'persona-7', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 5, 'Validado por el usuario', 'Vigencia pendiente'),
('S-21', 1, 0, 'persona-8', 'Condición', 'Perfil ficticio para demostración', 'Perfil ficticio para demostración', 6, 'Validado por el usuario', 'Vigencia pendiente'),
('S-22', 1, 0, 'cargo-1', 'Pertinencia propuesta', 'Revisar relación con la oferta de FRP', 'Revisar relación con la oferta de FRP', 5, 'Sugerido por PREVERIX', 'Vigencia pendiente'),
('S-23', 1, 0, 'cargo-2', 'Pertinencia propuesta', 'Revisar relación con la oferta de FRP', 'Revisar relación con la oferta de FRP', 5, 'Sugerido por PREVERIX', 'Vigencia pendiente'),
('S-24', 1, 0, 'cargo-3', 'Pertinencia propuesta', 'Revisar relación con la oferta de FRP', 'Revisar relación con la oferta de FRP', 5, 'Sugerido por PREVERIX', 'Vigencia pendiente'),
('S-25', 1, 0, 'cargo-4', 'Pertinencia propuesta', 'Revisar relación con la oferta de FRP', 'Revisar relación con la oferta de FRP', 5, 'Sugerido por PREVERIX', 'Vigencia pendiente'),
('DEMO-H', 1, 1, 'cargo-10', 'Área propuesta', 'Compras generales', 'Compras generales', 4, 'Reportado por tercero', 'Histórico'),
('DEMO-H', 2, 0, 'cargo-10', 'Área propuesta', 'Compras de bienes', 'Compras de bienes', 5, 'Reportado por tercero', 'Vigente con evidencia');

COMMIT;
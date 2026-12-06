-- Importar en una base VACÍA seleccionada. Motor de XAMPP: MariaDB 10.4+.
SET NAMES utf8mb4;
SET default_storage_engine=InnoDB;
CREATE TABLE organizacion (
 id INT PRIMARY KEY AUTO_INCREMENT, razon_social VARCHAR(150) NOT NULL, nombre_comercial VARCHAR(100) NOT NULL,
 alias_es VARCHAR(120) NOT NULL, alias_en VARCHAR(120) NOT NULL, dominio_oficial VARCHAR(150) NOT NULL
);
CREATE TABLE fuente (
 id INT PRIMARY KEY AUTO_INCREMENT, codigo VARCHAR(60) UNIQUE NOT NULL, simulada BOOLEAN NOT NULL,
 referencia VARCHAR(500) NOT NULL, autor VARCHAR(150) NOT NULL, seccion VARCHAR(150) NOT NULL,
 fecha_consulta DATE NOT NULL CHECK (YEAR(fecha_consulta)>0), fecha_dato VARCHAR(10), precision_fecha ENUM('día','mes','año','desconocida') NOT NULL,
 origen_id INT NOT NULL, CHECK (simulada IN (0,1) AND (NOT simulada OR BINARY codigo LIKE 'DEMO-%'))
);
CREATE TABLE cargo (
 id INT PRIMARY KEY AUTO_INCREMENT, organizacion_id INT NOT NULL, FOREIGN KEY(organizacion_id) REFERENCES organizacion(id),
 codigo VARCHAR(60) UNIQUE NOT NULL, simulado BOOLEAN NOT NULL,
 titulo_original VARCHAR(150) NOT NULL, idioma VARCHAR(12) NOT NULL, traduccion VARCHAR(150),
 familia VARCHAR(90) NOT NULL, nivel VARCHAR(60) NOT NULL, sede VARCHAR(100),
 CHECK (simulado IN (0,1) AND (NOT simulado OR BINARY codigo LIKE 'DEMO-%'))
);
CREATE TABLE persona (
 id INT PRIMARY KEY AUTO_INCREMENT, identificador VARCHAR(60) UNIQUE NOT NULL, nombre VARCHAR(150) NOT NULL,
 simulada BOOLEAN NOT NULL CHECK (simulada=1 AND BINARY identificador LIKE 'DEMO-%')
);
CREATE TABLE vinculo (
 id INT PRIMARY KEY AUTO_INCREMENT, organizacion_id INT NOT NULL, persona_id INT NOT NULL, cargo_id INT NULL,
 inicio DATE, fin DATE, FOREIGN KEY(organizacion_id) REFERENCES organizacion(id),
 FOREIGN KEY(persona_id) REFERENCES persona(id), FOREIGN KEY(cargo_id) REFERENCES cargo(id)
);
CREATE TABLE expediente (
 id INT PRIMARY KEY AUTO_INCREMENT, organizacion_id INT NOT NULL, pais VARCHAR(80) NOT NULL,
 oferta VARCHAR(240) NOT NULL, objetivo VARCHAR(240) NOT NULL, ruta VARCHAR(60) NOT NULL DEFAULT 'R00 → R01',
 profundidad VARCHAR(30) NOT NULL DEFAULT 'Estándar', modo VARCHAR(30) NOT NULL DEFAULT 'Desde cero',
 formato VARCHAR(20) NOT NULL DEFAULT 'PDF', hito VARCHAR(60) NOT NULL DEFAULT 'Pendiente', fuente_rfq_id INT,
 FOREIGN KEY(organizacion_id) REFERENCES organizacion(id), FOREIGN KEY(fuente_rfq_id) REFERENCES fuente(id),
 CHECK (CHAR_LENGTH(TRIM(pais))>0 AND CHAR_LENGTH(TRIM(oferta))>0 AND CHAR_LENGTH(TRIM(objetivo))>0)
);
CREATE TABLE celda (
 id INT PRIMARY KEY AUTO_INCREMENT, expediente_id INT NOT NULL, familia VARCHAR(90) NOT NULL, nivel VARCHAR(60) NOT NULL,
 aplica BOOLEAN NOT NULL, prioridad ENUM('Alta','Media','Baja') NOT NULL, estado VARCHAR(60) NOT NULL,
 consulta_es VARCHAR(240), consulta_en VARCHAR(240), causa VARCHAR(200),
 UNIQUE(expediente_id,familia,nivel), FOREIGN KEY(expediente_id) REFERENCES expediente(id)
);
CREATE TABLE accion (
 id INT PRIMARY KEY AUTO_INCREMENT, expediente_id INT NOT NULL, paso VARCHAR(100) NOT NULL, responsable VARCHAR(100),
 fecha DATE, canal VARCHAR(100), estado ENUM('Pendiente','En gestión','Completado','Bloqueado','No requerido') NOT NULL,
 cargo_id INT, fuente_id INT, FOREIGN KEY(expediente_id) REFERENCES expediente(id),
 FOREIGN KEY(cargo_id) REFERENCES cargo(id), FOREIGN KEY(fuente_id) REFERENCES fuente(id)
);
CREATE TABLE afirmacion (
 id INT PRIMARY KEY AUTO_INCREMENT, serie CHAR(36) NOT NULL, version INT NOT NULL CHECK(version>=1),
 historico BOOLEAN NOT NULL DEFAULT 0 CHECK(historico IN (0,1)), sujeto VARCHAR(60) NOT NULL,
 atributo VARCHAR(100) NOT NULL, valor VARCHAR(500) NOT NULL, literal VARCHAR(500) NOT NULL,
 fuente_id INT NOT NULL, evidencia ENUM('Confirmado por el cliente', 'Declarado por el profesional', 'Corroborado por fuentes independientes', 'Reportado por tercero', 'Sugerido por PREVERIX', 'Pendiente o en conflicto', 'Validado por el usuario') NOT NULL, vigencia ENUM('Vigente con evidencia', 'Vigencia pendiente', 'Histórico') NOT NULL,
 celda_id INT, FOREIGN KEY(fuente_id) REFERENCES fuente(id), FOREIGN KEY(celda_id) REFERENCES celda(id),
 UNIQUE(serie,version), actual CHAR(36) AS (IF(historico=0,serie,NULL)) STORED UNIQUE,
 CHECK (evidencia<>'' AND vigencia<>'')
);
DELIMITER //
CREATE TRIGGER titulo_literal BEFORE UPDATE ON cargo FOR EACH ROW
BEGIN
 IF BINARY OLD.titulo_original <> BINARY NEW.titulo_original THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Título original inmutable'; END IF;
END//
CREATE TRIGGER conservar_version BEFORE UPDATE ON afirmacion FOR EACH ROW
BEGIN
 IF NOT (OLD.historico=0 AND NEW.historico=1 AND OLD.id=NEW.id AND OLD.version=NEW.version
 AND BINARY OLD.serie=BINARY NEW.serie AND BINARY OLD.sujeto=BINARY NEW.sujeto AND BINARY OLD.atributo=BINARY NEW.atributo
 AND BINARY OLD.valor=BINARY NEW.valor AND BINARY OLD.literal=BINARY NEW.literal AND OLD.fuente_id=NEW.fuente_id
 AND OLD.evidencia=NEW.evidencia AND OLD.vigencia=NEW.vigencia AND (OLD.celda_id <=> NEW.celda_id))
 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Conserve el historial: inserte una nueva versión'; END IF;
END//
CREATE TRIGGER conservar_historial BEFORE DELETE ON afirmacion FOR EACH ROW
SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='No se eliminan versiones'//
CREATE TRIGGER validar_sujeto BEFORE INSERT ON afirmacion FOR EACH ROW
BEGIN
 DECLARE demo INT DEFAULT NULL;
 IF NEW.sujeto REGEXP '^cargo-[0-9]+$' THEN SELECT simulado INTO demo FROM cargo WHERE id=SUBSTRING_INDEX(NEW.sujeto,'-',-1);
 ELSEIF NEW.sujeto REGEXP '^persona-[0-9]+$' THEN SELECT simulada INTO demo FROM persona WHERE id=SUBSTRING_INDEX(NEW.sujeto,'-',-1);
 ELSEIF NEW.sujeto REGEXP '^organizacion-[0-9]+$' THEN SELECT 0 INTO demo FROM organizacion WHERE id=SUBSTRING_INDEX(NEW.sujeto,'-',-1);
 END IF;
 IF demo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Sujeto inexistente'; END IF;
 IF demo <> (SELECT simulada FROM fuente WHERE id=NEW.fuente_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fuente incompatible con el sujeto'; END IF;
END//
DELIMITER ;

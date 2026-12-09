<?php
declare(strict_types=1);
session_start();
if (!is_file(__DIR__.'/config.php')) { http_response_code(503); exit('Copia config.example.php a config.php y configura MySQL.'); }
$config=require __DIR__.'/config.php';
try { $db=new PDO($config['dsn'],$config['user'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
catch(PDOException $e){http_response_code(503);exit('Revisa la conexión local a MySQL.');}
const EVIDENCIA=["Confirmado por el cliente","Declarado por el profesional","Corroborado por fuentes independientes","Reportado por tercero","Sugerido por PREVERIX","Pendiente o en conflicto","Validado por el usuario"];
const VIGENCIA=["Vigente con evidencia","Vigencia pendiente","Histórico"];
function rows(string $sql,array $args=[]):array {global $db;$stmt=$db->prepare($sql);$stmt->execute($args);return $stmt->fetchAll();}
function h($x):string {return htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function choices(array $values,$current):void {foreach($values as $key=>$label) echo '<option value="'.h($key).'"'.((string)$current===(string)$key?' selected':'').'>'.h($label).'</option>';}
function token():string {return $_SESSION['csrf']??=bin2hex(random_bytes(24));}
function posted():bool {if($_SERVER['REQUEST_METHOD']!=='POST')return false;if(!hash_equals(token(),$_POST['csrf']??'')){http_response_code(403);exit('Sesión inválida.');}return true;}
function field($name,$default=''):string {return trim((string)($_POST[$name]??$default));}
function headpage($title):void {
    $page = basename($_SERVER['SCRIPT_NAME']);
    $section = $page === 'detalle.php' ? 'directorio.php' : $page;
    $links = ['index.php'=>'Expediente','directorio.php'=>'Directorio','registro.php'=>'Registrar evidencia','extraer.php'=>'Extraer afirmaciones','mapa.php'=>'Mapa','importar.php'=>'Importar plan','reporte.php'=>'Reporte R01','informes.php'=>'Informes'];
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' · PREVERIX</title><link rel="stylesheet" href="style.css?v=3"></head><body><header><img class="marca" src="logo-preverix.png" alt="PREVERIX"><nav aria-label="Principal">';
    foreach ($links as $url=>$label) {
        echo '<a href="'.$url.'"'.($section===$url?' aria-current="location"':'').'>'.$label.'</a>';
    }
    echo '</nav></header><main><h1>'.h($title).'</h1>';
}
function badge($e):string {return '<span class="'.($e===EVIDENCIA[4]?'inferencia':'estado').'">'.h($e).'</span>';}
function sujetos():array {return rows("SELECT CONCAT('cargo-',id) clave,titulo_original nombre,simulado demo FROM cargo UNION ALL SELECT CONCAT('persona-',id),nombre,simulada FROM persona UNION ALL SELECT CONCAT('organizacion-',id),nombre_comercial,codigo_demo IS NOT NULL FROM organizacion");}

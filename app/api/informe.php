<?php
require dirname(__DIR__).'/base.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
$env = parse_ini_file(dirname(__DIR__,2).'/.env',false,INI_SCANNER_RAW) ?: [];
$token = $env['N8N_REPORT_TOKEN']??'';
if ($token==='' || !hash_equals($token,$_SERVER['HTTP_X_PREVERIX_TOKEN']??'')) {
    http_response_code(403);
    exit;
}
$contenido = json_decode(file_get_contents('php://input',false,null,0,16000),true);
$texto = $contenido['resumen']??null;
if (!is_string($texto) || trim($texto)==='' || mb_strlen($texto)>1000) {
    http_response_code(422);
    echo '{"error":"El resumen debe tener entre 1 y 1000 caracteres."}';
    exit;
}
rows('INSERT INTO informe_auditoria(resumen) VALUES(?)',[$texto]);
http_response_code(201);
echo json_encode(['id'=>(int)$db->lastInsertId()]);

<?php
require dirname(__DIR__).'/base.php';
require dirname(__DIR__).'/auditor.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit;
}
echo json_encode(auditar(), JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);

<?php
declare(strict_types=1);

require dirname(__DIR__).'/app/auditor.php';
$db = new PDO(
    'mysql:host='.getenv('MCP_HOST').';port='.getenv('MCP_PORT').';dbname='.getenv('MCP_DATABASE').';charset=utf8mb4',
    getenv('MCP_USER'), getenv('MCP_PASSWORD'),
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
);
function rows(string $sql,array $args=[]): array {
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($args);
    return $stmt->fetchAll();
}
echo json_encode(auditar(),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);

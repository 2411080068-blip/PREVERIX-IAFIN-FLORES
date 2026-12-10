<?php
require_once dirname(__DIR__).'/app/catalogos.php';
require_once dirname(__DIR__).'/app/motor.php';
require_once dirname(__DIR__).'/app/auditor.php';
require_once dirname(__DIR__).'/app/plan.php';
function rows(string $sql,array $args=[]): array {
    $GLOBALS['ultimaConsulta']=[$sql,$args];
    return $GLOBALS['filasPrueba']??[];
}
<?php
declare(strict_types=1);

const HITOS = ['Registro','Categoría','Interlocutor','Presentación','Evaluación','Solicitud de cotización'];
const ADVERTENCIA_R01 = 'El plan no garantiza una solicitud de cotización.';

function fichaR01(int $id = 1): array {
    return rows('SELECT e.*,o.nombre_comercial cliente FROM expediente e
        JOIN organizacion o ON o.id=e.organizacion_id WHERE e.id=?', [$id])[0];
}

function validarPlan(string $json): array {
    if (strlen($json)>30000) throw new InvalidArgumentException('El JSON excede el tamaño permitido.');
    $plan = json_decode($json,true,32,JSON_THROW_ON_ERROR);
    if (!is_array($plan) || ($plan['advertencia']??null)!==ADVERTENCIA_R01
        || !is_array($plan['plan_r01']??null) || !array_is_list($plan['plan_r01'])
        || count($plan['plan_r01'])<5 || count($plan['plan_r01'])>8
        || !is_array($plan['vacios_que_limitan_el_plan']??null) || !array_is_list($plan['vacios_que_limitan_el_plan'])) {
        throw new InvalidArgumentException('Revisa la estructura, la advertencia y el número de pasos.');
    }
    foreach ($plan['vacios_que_limitan_el_plan'] as $vacio) {
        if (!is_string($vacio) || trim($vacio)==='') throw new InvalidArgumentException('Cada vacío debe describirse con texto.');
    }
    $alcanzados = [];
    foreach ($plan['plan_r01'] as $i => $paso) {
        if (!is_array($paso) || ($paso['paso']??null)!==$i+1
            || !is_string($paso['accion']??null) || mb_strlen($paso['accion'])>500
            || !is_string($paso['cargo_o_canal']??null) || trim($paso['cargo_o_canal'])===''
            || !in_array($paso['pertinencia']??null,['alta','media','baja'],true)
            || !in_array($paso['confianza']??null,EVIDENCIA,true)
            || !is_bool($paso['es_verificacion']??null) || !is_bool($paso['simulado']??null)
            || !is_array($paso['afirmaciones_citadas']??null) || !$paso['afirmaciones_citadas']) {
            throw new InvalidArgumentException('Paso '.($i+1).' inválido: revisa numeración, campos y citas.');
        }
        $hito = explode(':',$paso['accion'],2);
        if (count($hito)!==2 || !in_array($hito[0],HITOS,true) || trim($hito[1])==='') {
            throw new InvalidArgumentException('Inicia cada acción con el nombre de su hito y dos puntos.');
        }
        $alcanzados[] = $hito[0];
        $estados = [];
        $destinos = [];
        $simulado = false;
        $verificar = false;
        foreach ($paso['afirmaciones_citadas'] as $codigo) {
            if (!is_string($codigo) || !preg_match('/^AF-([1-9][0-9]*)$/D',$codigo,$m)) {
                throw new InvalidArgumentException('Usa códigos de afirmación AF- devueltos por MCP.');
            }
            $registro = rows("SELECT a.evidencia,a.vigencia,a.atributo,a.valor,c.codigo,f.simulada
                FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
                LEFT JOIN cargo c ON a.sujeto=CONCAT('cargo-',c.id)
                WHERE a.id=? AND a.historico=0 AND a.vigencia<>'Histórico'",[$m[1]])[0]??null;
            if (!$registro) throw new InvalidArgumentException('Cita inexistente o histórica: '.$codigo);
            $estados[] = $registro['evidencia'];
            $simulado = $simulado || (bool)$registro['simulada'];
            $verificar = $verificar || in_array($registro['evidencia'],[EVIDENCIA[4],EVIDENCIA[5]],true)
                || $registro['vigencia']===VIGENCIA[1];
            if ($registro['codigo']) $destinos[] = $registro['codigo'];
            if ($registro['atributo']==='canal' && $registro['evidencia']===EVIDENCIA[0]) $destinos[] = $registro['valor'];
        }
        if (!in_array($paso['confianza'],$estados,true) || $simulado!==$paso['simulado']
            || ($verificar && !$paso['es_verificacion']) || !in_array($paso['cargo_o_canal'],$destinos,true)) {
            throw new InvalidArgumentException('Las citas del paso '.($i+1).' deben respaldar su confianza, destino y carácter simulado o de verificación.');
        }
    }
    if (array_diff(HITOS,$alcanzados)) throw new InvalidArgumentException('El plan debe cubrir los seis hitos R01.');
    return $plan;
}

function aceptarPlan(array $plan): int {
    global $db;
    $json = json_encode($plan,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    $db->beginTransaction();
    try {
        rows('INSERT INTO plan_r01 (expediente_id,huella,propuesta) VALUES (1,?,?)
            ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)',[hash('sha256',$json),$json]);
        $id = (int)$db->lastInsertId();
        foreach ($plan['plan_r01'] as $paso) {
            rows("INSERT INTO paso_r01(plan_id,numero,hito,accion) VALUES(?,?,?,?)
                ON DUPLICATE KEY UPDATE numero=VALUES(numero)",
                [$id,$paso['paso'],explode(':',$paso['accion'],2)[0],$paso['accion']]);
        }
        $db->commit();
        return $id;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

function imprimirPasos(array $plan, array $estados = []): void {
    echo '<ol>';
    foreach ($plan['plan_r01'] as $p) {
        echo '<li><strong>'.h($p['accion']).'</strong><br>'.h($p['cargo_o_canal'])
            .' · Pertinencia '.h($p['pertinencia']).' · Confianza '.h($p['confianza'])
            .' · '.h(implode(', ',$p['afirmaciones_citadas']))
            .($p['es_verificacion']?' · Verificación':'').($p['simulado']?' · Simulado':'')
            .(isset($estados[$p['paso']])?' · '.h($estados[$p['paso']]):'').'</li>';
    }
    echo '</ol><p>'.h($plan['advertencia']).'</p>';
}

<?php
declare(strict_types=1);

function auditar(int $expediente = 1): array {
    $celdas = rows("SELECT m.id,m.familia,m.nivel,m.aplica,m.prioridad,m.consulta_es,m.consulta_en,
        COUNT(DISTINCT c.id) cargos, COUNT(DISTINCT a.id) afirmaciones,
        MAX(a.evidencia IN ('Confirmado por el cliente','Corroborado por fuentes independientes')
            AND a.vigencia='Vigente con evidencia') cliente,
        MAX(a.evidencia NOT IN ('Sugerido por PREVERIX','Pendiente o en conflicto')) parcial
        FROM celda m JOIN expediente e ON e.id=m.expediente_id
        LEFT JOIN cargo c ON c.familia=m.familia AND c.nivel=m.nivel
            AND (c.organizacion_id=e.organizacion_id OR c.simulado=1)
        LEFT JOIN afirmacion a ON a.sujeto=CONCAT('cargo-',c.id)
            AND a.historico=0 AND a.vigencia<>'Histórico'
        WHERE m.expediente_id=? GROUP BY m.id,m.familia,m.nivel,m.aplica,m.prioridad,m.consulta_es,m.consulta_en
        ORDER BY m.id", [$expediente]);
    return clasificarMatriz($celdas);
}

function clasificarMatriz(array $celdas): array {
    $vacios = [];
    foreach ($celdas as &$celda) {
        $estado = match (true) {
            !(bool)$celda['aplica'] => 'No aplica',
            (int)$celda['afirmaciones'] === 0 => 'Sin evidencia',
            (bool)$celda['cliente'] => 'Con evidencia del cliente',
            (bool)$celda['parcial'] => 'Evidencia parcial',
            default => 'Solo sugerida',
        };
        $celda['estado'] = $estado;
        unset($celda['cliente'], $celda['parcial']);
        $motivo = match ($estado) {
            'Sin evidencia' => 'Sin afirmaciones actuales asociadas a cargos de la celda.',
            'Solo sugerida' => 'Las afirmaciones disponibles son sugerencias o están pendientes.',
            'Evidencia parcial' => 'Falta evidencia vigente confirmada por el cliente o corroborada por fuentes independientes.',
            default => null,
        };
        if ($motivo === null) continue;
        $tarea = 'Buscar una fuente oficial para '.$celda['familia'].' / '.$celda['nivel'].'.';
        $consultas = array_filter([$celda['consulta_es'], $celda['consulta_en']]);
        if ($consultas) $tarea .= ' Consultas del D0: '.implode(' · ', $consultas);
        $vacios[] = ['celda'=>$celda['id'],'estado'=>$estado,'familia'=>$celda['familia'],
            'nivel'=>$celda['nivel'],'motivo'=>$motivo,'tarea'=>$tarea];
    }
    unset($celda);
    $cierre = 'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos';
    if (count($celdas) !== 9) throw new RuntimeException('El expediente debe tener las nueve celdas del D0.');
    return ['celdas'=>$celdas,'vacios'=>$vacios,'alcance'=>'Parcial','limitaciones'=>[$cierre],
        'mensaje'=>$vacios ? 'Vacíos de investigación detectados.' : $cierre];
}

function mapa(array $auditoria): void {
    $niveles = array_unique(array_column($auditoria['celdas'],'nivel'));
    $familias = array_unique(array_column($auditoria['celdas'],'familia'));
    $matriz = [];
    foreach ($auditoria['celdas'] as $c) $matriz[$c['familia']][$c['nivel']] = $c;
    $colores = ['No aplica'=>'#e2e8f0','Sin evidencia'=>'#ffdce0','Solo sugerida'=>'#f3e8ff',
        'Evidencia parcial'=>'#fff0b8','Con evidencia del cliente'=>'#c7f0db'];
    echo '<table class="mapa-r01"><thead><tr><th>Familia</th>';
    foreach ($niveles as $nivel) echo '<th>'.h($nivel).'</th>';
    echo '</tr></thead><tbody>';
    foreach ($familias as $familia) {
        echo '<tr><th>'.h($familia).'</th>';
        foreach ($niveles as $nivel) {
            $c = $matriz[$familia][$nivel];
            $url = 'directorio.php?'.http_build_query(['familia'=>$familia,'nivel'=>$nivel]);
            echo '<td style="background:'.$colores[$c['estado']].'"><a href="'.h($url).'">'.h($c['estado']).'</a><br>'
                .h($c['cargos']).' cargos · '.h($c['afirmaciones']).' afirmaciones</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}

function listaVacios(array $auditoria): void {
    echo '<p>'.h($auditoria['mensaje']).'</p>';
    if (!$auditoria['vacios']) return;
    echo '<ul>';
    foreach ($auditoria['vacios'] as $v) {
        echo '<li><strong>'.h($v['familia'].' · '.$v['nivel']).'</strong> '.h($v['motivo']).' '.h($v['tarea']).'</li>';
    }
    echo '</ul>';
}

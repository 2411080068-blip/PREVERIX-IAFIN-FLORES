<?php
require __DIR__.'/base.php';
require __DIR__.'/auditor.php';
require __DIR__.'/plan.php';
$id = (int)($_GET['id']??0);
$registro = rows('SELECT * FROM plan_r01 WHERE expediente_id=1 AND (?=0 OR id=?) ORDER BY id DESC LIMIT 1',[$id,$id])[0]??null;
headpage('Reporte R01');
if (!$registro) {
    echo '<p>Importa y acepta un plan para generar el reporte.</p></main></body></html>';
    exit;
}
$ficha = fichaR01();
$auditoria = auditar();
$plan = json_decode($registro['propuesta'],true,32,JSON_THROW_ON_ERROR);
$estados = array_column(rows('SELECT numero,estado FROM paso_r01 WHERE plan_id=?',[$registro['id']]),'estado','numero');
?>
<style>@page{size:A4;margin:10mm}@media print{header,.imprimir{display:none}body{background:white;font-size:8.6pt;line-height:1.18}main{margin:0;padding:0;box-shadow:none}h1{font-size:20pt;margin:0 0 5pt}h2{font-size:12pt;margin:8pt 0 4pt}p{margin:4pt 0}th,td{padding:3pt;font-size:8pt}table{print-color-adjust:exact}ul,ol{margin:4pt 0;padding-left:18pt}li{margin:0 0 3pt;break-inside:avoid}.cobertura ul{columns:2;column-gap:18pt}}</style>
<button class="imprimir" onclick="window.print()">Imprimir o guardar PDF</button>
<p><?=h($ficha['cliente'])?> · <?=h($ficha['pais'])?> · <?=h($ficha['ruta'])?> · <?=h($registro['creado'])?></p>
<p><?=h($ficha['oferta'])?>. <?=h($ficha['objetivo'])?></p>
<h2>Mapa y vacíos</h2><section class="cobertura">
<?php mapa($auditoria); listaVacios($auditoria); ?></section>
<h2>Plan aceptado</h2>
<?php imprimirPasos($plan,$estados); ?>
</main></body></html>

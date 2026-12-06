<?php
require __DIR__.'/base.php';
$key=$_GET['sujeto']??'';$subject=array_column(sujetos(),null,'clave')[$key]??null;
if(!$subject){http_response_code(404);exit('Sujeto inexistente');}
$claims=rows('SELECT a.*,f.codigo,f.simulada,f.referencia,f.autor,f.seccion,f.fecha_consulta,f.fecha_dato FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id WHERE sujeto=? ORDER BY serie,version DESC',[$key]);
headpage($subject['nombre']);
if($subject['demo'])echo '<span class="demo">Simulado</span>';
if(str_starts_with($key,'cargo-')){
 $c=rows('SELECT * FROM cargo WHERE id=?',[substr($key,6)])[0];
 echo '<section class="card"><b>Título original</b> '.h($c['titulo_original']).' · '.h($c['idioma']).'<br><b>Traducción</b> '.h($c['traduccion']??'Pendiente').'<br>'.h($c['familia']).' · '.h($c['nivel']).'</section>';
}
?><p><a class="btn" href="registro.php?sujeto=<?=h($key)?>">Registrar afirmación</a></p><h2>Afirmaciones e historial</h2>
<?php foreach($claims as $a):?><article class="<?=$a['historico']?'historica':'actual'?>"><strong><?=h($a['atributo'])?></strong> <span class="version">Versión <?=h($a['version'])?> · <?= $a['historico']?'Histórica':'Actual' ?></span>
<p><?=h($a['valor'])?></p><?=badge($a['evidencia'])?> · <?=h($a['historico']?'Histórico':$a['vigencia'])?>
<p>Fragmento: <?=h($a['literal'])?></p><p>Fuente <?=h($a['codigo'])?> · <?=h($a['autor'])?> · <?=h($a['seccion'])?> · <?php if($a['simulada']):?><a href="registro.php?fuente=<?=h($a['fuente_id'])?>"><?=h($a['referencia'])?> (Simulado)</a><?php else:?><a href="<?=h($a['referencia'])?>"><?=h($a['referencia'])?></a><?php endif;?></p>
<small>Fecha del dato: <?=h($a['fecha_dato']??'Desconocida')?> · Fecha de consulta: <?=h($a['fecha_consulta'])?></small>
<?php if(!$a['historico']):?><p><a href="registro.php?corregir=<?=h($a['id'])?>">Corregir esta versión</a></p><?php endif;?></article><?php endforeach;?></main></html>
<?php
require __DIR__.'/base.php';
$id=isset($_GET['nuevo'])?0:(int)($_GET['id']??(rows('SELECT MIN(id) id FROM expediente')[0]['id']??0));
$current=$id?(rows('SELECT * FROM expediente WHERE id=?',[$id])[0]??null):[];
if($id && !$current){http_response_code(404);exit('Expediente inexistente');}
$org=array_column(rows('SELECT id,razon_social FROM organizacion'),'razon_social','id');
$error='';
if(posted()){
 $client=field('organizacion_id');$pais=field('pais');$oferta=field('oferta');$objetivo=field('objetivo');
 if(!isset($org[$client])||$pais===''||$oferta===''||$objetivo==='')$error='Completa cliente, país, oferta y objetivo.';
 elseif(mb_strlen($pais)>80||mb_strlen($oferta)>240||mb_strlen($objetivo)>240)$error='Revisa la longitud de los campos.';
 else{
 $args=[$client,$pais,$oferta,$objetivo];
 if($id){$args[]=$id;rows('UPDATE expediente SET organizacion_id=?,pais=?,oferta=?,objetivo=? WHERE id=?',$args);}
 else{rows('INSERT INTO expediente(organizacion_id,pais,oferta,objetivo) VALUES(?,?,?,?)',$args);$id=$db->lastInsertId();}
 header('Location: index.php?id='.$id.'&guardado=1');exit;}
}
headpage('Ficha de expediente'); ?>
<div class="fichas"><a href="?nuevo=1">+ Crear expediente</a>
<?php foreach(rows('SELECT id FROM expediente ORDER BY id') as $r): ?> <a <?=($id==(int)$r['id'])?'aria-current="page"':''?> href="?id=<?=h($r['id'])?>">Ficha <?=h($r['id'])?></a><?php endforeach; ?>
</div><?php if(isset($_GET['guardado'])): ?><p role="status">Expediente guardado.</p><?php endif; ?>
<?php if($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=token()?>"><label>Cliente<select required name="organizacion_id"><option value="">Seleccionar</option><?php choices($org,field('organizacion_id',$current['organizacion_id']??''));?></select></label>
<?php foreach(['pais'=>'País','oferta'=>'Oferta','objetivo'=>'Objetivo'] as $k=>$label): ?><label><?=h($label)?><input required maxlength="<?=$k==='pais'?80:240?>" name="<?=$k?>" value="<?=h(field($k,$current[$k]??''))?>"></label><?php endforeach; ?>
<p>Ruta R00 → R01 · Profundidad estándar · Desde cero · Reporte PDF</p><button>Guardar expediente</button></form></main></html>
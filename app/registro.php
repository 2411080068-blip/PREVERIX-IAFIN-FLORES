<?php
require __DIR__.'/base.php';
if(isset($_GET['fuente'])){
 $f=rows('SELECT * FROM fuente WHERE id=?',[(int)$_GET['fuente']])[0]??null;
 if(!$f){http_response_code(404);exit;}
 headpage($f['referencia']);echo '<section class="card">'.h($f['codigo']).' · '.h($f['autor']).' · Consulta '.h($f['fecha_consulta']).'</section></main></html>';exit;
}
$id=(int)($_GET['corregir']??0);
$old=$id?(rows('SELECT * FROM afirmacion WHERE id=?',[$id])[0]??null):[];
if($id&&!$old){http_response_code(404);exit('Versión inexistente');}
$subjects=array_column(sujetos(),null,'clave');
$sources=array_column(rows('SELECT * FROM fuente ORDER BY id'),null,'id');
$key=$old['sujeto']??field('sujeto',$_GET['sujeto']??'');
$error='';
if(posted()){
 $attr=$old['atributo']??field('atributo');$val=field('valor');$literal=field('literal');
 $src=field('fuente_id');$ev=field('evidencia');$vig=field('vigencia');
 if(!isset($sources[$src]))$error='Selecciona una fuente existente.';
 elseif(!isset($subjects[$key])||$subjects[$key]['demo']!=$sources[$src]['simulada'])$error='La fuente debe corresponder al tipo de sujeto (real o simulado).';
 elseif(!$attr||!$val||!$literal||mb_strlen($attr)>100||mb_strlen($val)>500||mb_strlen($literal)>500)$error='Revisa atributo, valor y fragmento.';
 elseif(!in_array($ev,EVIDENCIA,true)||!in_array($vig,VIGENCIA,true))$error='Estado fuera del catálogo.';
 else{
 try{
 $db->beginTransaction();
 if($id){
 $locked=rows('SELECT * FROM afirmacion WHERE id=? FOR UPDATE',[$id])[0];
 if($locked['historico'])throw new DomainException('Esta versión ya fue corregida. Abre la versión actual.');
 rows('UPDATE afirmacion SET historico=1 WHERE id=?',[$id]);
 }
 rows('INSERT INTO afirmacion(serie,version,sujeto,atributo,valor,literal,fuente_id,evidencia,vigencia,celda_id) VALUES(COALESCE(?,UUID()),?,?,?,?,?,?,?,?,?)',[$old['serie']??null,($old['version']??0)+1,$key,$attr,$val,$literal,$src,$ev,$vig,$old['celda_id']??null]);
 $db->commit();header('Location: detalle.php?sujeto='.rawurlencode($key));exit;
 }catch(Throwable $e){if($db->inTransaction())$db->rollBack();$error=$e instanceof DomainException?$e->getMessage():'No se guardó la afirmación. Verifica la fuente y la versión.';}
 }
 if($error)error_log('PREVERIX rechazo P4: '.$error);
}
headpage($id?'Corregir afirmación':'Registrar afirmación');?>
<?php if($error):?><p class="error" role="alert"><?=h($error)?></p><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=token()?>">
<label>Sujeto<select name="sujeto" required <?=$id?'disabled':''?>><option value="">Seleccionar</option><?php foreach($subjects as $s)choices([$s['clave']=>$s['nombre'].($s['demo']?' · Simulado':'')],$key);?></select></label>
<?php foreach(['atributo'=>'Atributo','valor'=>'Valor','literal'=>'Fragmento literal de la fuente'] as $k=>$label):?><label><?=$label?><input name="<?=$k?>" required maxlength="<?=$k==='atributo'?100:500?>" <?=($id&&$k==='atributo')?'readonly':''?> value="<?=h(field($k,$old[$k]??''))?>"></label><?php endforeach;?>
<label>Fuente<select required name="fuente_id"><option value="">Seleccionar fuente</option><?php foreach($sources as $s)choices([$s['id']=>$s['codigo'].' · '.$s['seccion'].($s['simulada']?' · Simulado':'')],field('fuente_id',$old['fuente_id']??''));?></select></label>
<?php foreach(['evidencia'=>EVIDENCIA,'vigencia'=>VIGENCIA] as $k=>$values):?><label><?=ucfirst($k)?><select required name="<?=$k?>"><option value="">Seleccionar</option><?php choices(array_combine($values,$values),field($k,$old[$k]??''));?></select></label><?php endforeach;?>
<button><?=$id?'Guardar nueva versión':'Guardar afirmación'?></button></form></main></html>
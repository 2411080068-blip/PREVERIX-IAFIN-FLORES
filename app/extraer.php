<?php
require __DIR__.'/base.php';require __DIR__.'/motor.php';
$registroError='';
if($_SERVER['REQUEST_METHOD']==='POST' && field('accion')==='registrar' && posted()){
    $codigo=field('codigo');$tipo=field('tipo');$texto=field('contenido');$fecha=field('fecha');
    if(!preg_match('/^DEMO-[A-Za-z0-9-]{1,50}$/D',$codigo) || !in_array($tipo,['oficial','profesional','tercero'],true) || !$texto || mb_strlen($texto)>16000){
        $registroError='Revisa código DEMO-, tipo y texto (máximo 16 000 caracteres).';
    } elseif($fecha!=='' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$fecha) || !checkdate((int)substr($fecha,5,2),(int)substr($fecha,8,2),(int)substr($fecha,0,4)))){
        $registroError='Fecha del dato inválida.';
    } else {
        try{
            rows("INSERT INTO fuente(codigo,simulada,referencia,autor,seccion,fecha_consulta,fecha_dato,precision_fecha,origen_id,tipo,texto) VALUES(?,1,?,'Equipo PREVERIX','Texto de prueba',CURRENT_DATE,?,?,0,?,?)",[$codigo,$codigo,$fecha?:null,$fecha?'día':'desconocida',$tipo,$texto]);
            header('Location: extraer.php?id='.$db->lastInsertId());exit;
        }catch(PDOException $e){$registroError='No se pudo registrar la fuente. Comprueba que el código sea único.';}
    }
}
$fuentes=rows("SELECT * FROM fuente WHERE simulada=1 AND tipo IS NOT NULL AND texto IS NOT NULL ORDER BY codigo");
$id=(int)($_POST['id']??$_GET['id']??($fuentes[0]['id']??0));
$f=array_column($fuentes,null,'id')[$id]??null;$resultado=null;$error='';
if(field('accion')!=='registrar' && posted()){
 try{
 if(!$f)throw new RuntimeException('Selecciona una fuente registrada.');
 if(normal(field('texto'))!==normal($f['texto'])) throw new RuntimeException('El texto debe coincidir con la fuente registrada.');
 [$json,$modelo]=gemini($f);$resultado=procesar($f,$json,$modelo);
 }catch(PDOException $e){error_log('PREVERIX D4: '.$e->getCode());$error='No se pudo registrar la ingesta. La transacción se revirtió.';}
 catch(RuntimeException $e){$error=$e->getMessage();}
}
$historial=$f ? rows('SELECT id,creada,modelo FROM ejecucion WHERE fuente_id=? ORDER BY id DESC',[$id]) : [];
if($_SERVER['REQUEST_METHOD']==='GET' && isset($_GET['ejecucion'])){
    $guardada=rows('SELECT resultado FROM ejecucion WHERE id=? AND fuente_id=?',[(int)$_GET['ejecucion'],$id]);
    if($guardada) $resultado=json_decode($guardada[0]['resultado'],true,512,JSON_THROW_ON_ERROR);
}
headpage('Extraer afirmaciones');?>
<?php if($registroError):?><p class="error"><?=h($registroError)?></p><?php endif;?>
<details><summary>Registrar fuente simulada</summary><form method="post"><input type="hidden" name="accion" value="registrar"><input type="hidden" name="csrf" value="<?=token()?>">
<label>Código DEMO-<input name="codigo" required></label><label>Tipo<select name="tipo"><option value="oficial">Oficial del cliente</option><option value="profesional">Declaración del profesional</option><option value="tercero">Tercero</option></select></label><label>Fecha del dato (opcional)<input type="date" name="fecha"></label><label>Texto original<textarea name="contenido" maxlength="16000" required></textarea></label><button>Guardar fuente</button></form></details>
<form method="get"><label>Fuente de prueba<select name="id"><?php choices(array_column($fuentes,'codigo','id'),$id);?></select></label><button>Cargar fuente</button></form>
<?php if($f):?><form method="post"><input type="hidden" name="csrf" value="<?=token()?>"><input type="hidden" name="id" value="<?=$id?>">
<p><strong><?=h($f['codigo'])?></strong> · Simulado · <?=h($f['tipo'])?> · Fecha del dato: <?=h($f['fecha_dato']??'Desconocida')?></p>
<label style="grid-column:1/-1">Texto fuente<textarea rows="6" name="texto" required><?=h($f['texto'])?></textarea></label><button>Extraer con Gemini</button></form><?php endif;?>
<?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?>
<?php if($historial):?><details><summary>Consultar ejecuciones guardadas</summary><ul><?php foreach($historial as $h):?><li><a href="?id=<?=$id?>&amp;ejecucion=<?=(int)$h['id']?>">Ejecución #<?=(int)$h['id']?> · <?=h($h['creada'])?> · <?=h($h['modelo'])?></a></li><?php endforeach;?></ul></details><?php endif;?>
<?php if($resultado):?><h2>Resultado de la ingesta</h2><p><?=count($resultado['aceptadas'])?> altas · <?=count($resultado['descartadas'])?> descartadas · <?=$resultado['propuestas']?> propuestas</p>
<h3>Aceptadas</h3><?php foreach($resultado['aceptadas'] as $a):?><article><a href="detalle.php?sujeto=<?=h($a['sujeto'])?>"><?=h($a['atributo'].' · '.$a['valor'])?></a> <?=badge($a['estado'])?> · <?=h($a['vigencia'])?></article><?php endforeach;?>
<h3>Descartadas</h3><?php foreach($resultado['descartadas'] as $d):?><p><?=h(implode(' · ',$d))?></p><?php endforeach;?>
<h3>Instrucciones detectadas</h3><?php foreach($resultado['instrucciones'] as $i):?><blockquote><strong>VR-6 · Fragmento excluido</strong><br><?=h($i)?></blockquote><?php endforeach;endif;?></main></body></html>
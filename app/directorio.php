<?php
require __DIR__.'/base.php';
$catalogos=['familia'=>array_column(rows('SELECT DISTINCT familia FROM cargo ORDER BY familia'),'familia'),
'nivel'=>array_column(rows('SELECT DISTINCT nivel FROM cargo ORDER BY nivel'),'nivel'),'evidencia'=>EVIDENCIA,'vigencia'=>VIGENCIA,'situacion'=>['Sin titular o sin cargo']];
$sql="SELECT s.*, a.atributo,a.valor,a.evidencia,a.vigencia FROM (
 SELECT CONCAT('cargo-',c.id) clave,c.titulo_original nombre,c.codigo,c.simulado demo,c.familia,c.nivel,COALESCE(p.nombre,'Sin titular') relacion,v.persona_id IS NULL libre FROM cargo c LEFT JOIN vinculo v ON v.cargo_id=c.id LEFT JOIN persona p ON p.id=v.persona_id
 UNION ALL SELECT CONCAT('persona-',p.id),p.nombre,p.identificador,p.simulada,c.familia,c.nivel,COALESCE(c.titulo_original,'Sin cargo conocido'),v.cargo_id IS NULL FROM persona p LEFT JOIN vinculo v ON v.persona_id=p.id LEFT JOIN cargo c ON c.id=v.cargo_id
 UNION ALL SELECT CONCAT('organizacion-',id),nombre_comercial,COALESCE(codigo_demo,dominio_oficial),codigo_demo IS NOT NULL,NULL,NULL,'Organización',0 FROM organizacion
 ) s LEFT JOIN afirmacion a ON a.sujeto=s.clave AND a.historico=0 WHERE 1=1";
$args=[];
foreach(['familia'=>'s.familia','nivel'=>'s.nivel','evidencia'=>'a.evidencia','vigencia'=>'a.vigencia'] as $key=>$column){
 if(($_GET[$key]??'')!==''){ $sql.=" AND $column=?";$args[]=$_GET[$key]; }
}
if(!empty($_GET['situacion']))$sql.=' AND s.libre=1';
$items=rows($sql." ORDER BY CASE WHEN s.relacion='Organización' THEN 0 WHEN a.evidencia='Sugerido por PREVERIX' THEN 1 ELSE 2 END,s.nombre,a.id",$args);
headpage('Directorio con evidencia');?>
<form class="filters"><?php foreach($catalogos as $key=>$values):?><label><?=h(ucfirst(str_replace('situacion','Situación',$key)))?><select name="<?=$key?>"><option value="">Todos</option><?php choices(array_combine($values,$values),$_GET[$key]??'');?></select></label><?php endforeach;?><button>Filtrar</button><a href="directorio.php">Limpiar</a></form>
<p><?=count($items)?> filas · <span class="inferencia">Sugerido por PREVERIX</span> indica una inferencia.</p>
<div class="scroll"><table><thead><tr><th>Registro</th><th>Relación</th><th>Atributo y valor</th><th>Evidencia</th><th>Vigencia</th></tr></thead><tbody>
<?php foreach($items as $x):?><tr><td><a href="detalle.php?sujeto=<?=h($x['clave'])?>"><?=h($x['nombre'])?></a> <?php if($x['demo']):?><small class="demo">Simulado</small><?php endif;?><br><small><?=h($x['codigo'])?></small></td><td><?=h($x['relacion'])?></td><td><?=h($x['atributo']??'Sin afirmación')?> · <?=h($x['valor'])?></td><td><?=badge($x['evidencia']??'Sin evidencia')?></td><td><?=h($x['vigencia'])?></td></tr><?php endforeach;?></tbody></table></div></main></html>
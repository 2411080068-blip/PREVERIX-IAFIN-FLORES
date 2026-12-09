<?php
require __DIR__.'/base.php';
require __DIR__.'/plan.php';
$error = '';
$plan = null;
$json = field('json');
if (posted()) {
    try {
        if (field('modo')==='aceptar' && !hash_equals($_SESSION['revision_r01']??'',hash('sha256',$json))) {
            throw new InvalidArgumentException('Revisa la propuesta antes de aceptarla.');
        }
        $plan = validarPlan($json);
        if (field('modo')==='aceptar') {
            $id = aceptarPlan($plan);
            unset($_SESSION['revision_r01']);
            header('Location: reporte.php?id='.$id);
            exit;
        }
        $_SESSION['revision_r01'] = hash('sha256',$json);
    } catch (JsonException|InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}
headpage('Importar plan R01');
?>
<?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=token()?>">
<label>JSON generado por el agente de VS Code<textarea name="json" rows="10" required><?=h($json)?></textarea></label>
<button name="modo" value="revisar">Revisar propuesta</button></form>
<?php if ($plan): ?>
<h2>Propuesta validada</h2>
<?php imprimirPasos($plan); ?>
<form method="post"><input type="hidden" name="csrf" value="<?=token()?>">
<input type="hidden" name="json" value="<?=h($json)?>">
<button name="modo" value="aceptar">Aceptar plan</button></form>
<?php endif; ?>
</main></body></html>

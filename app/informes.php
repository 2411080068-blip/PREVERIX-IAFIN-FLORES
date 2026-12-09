<?php
require __DIR__.'/base.php';
$informes = rows('SELECT id,creado,resumen FROM informe_auditoria ORDER BY id DESC LIMIT 30');
headpage('Informes de auditoría');
?>
<?php if (!$informes): ?><p>Aún no hay informes guardados desde n8n.</p><?php endif; ?>
<?php foreach ($informes as $informe): ?>
<article><h2>Informe #<?=h($informe['id'])?></h2><p><?=h($informe['creado'])?></p>
<p><?=nl2br(h($informe['resumen']))?></p></article>
<?php endforeach; ?>
</main></body></html>

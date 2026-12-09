<?php
require __DIR__.'/base.php';
require __DIR__.'/auditor.php';
$auditoria = auditar();
headpage('Mapa de cobertura');
?>
<div class="scroll"><?php mapa($auditoria); ?></div>
<h2>Vacíos de investigación</h2>
<?php listaVacios($auditoria); ?>
</main></body></html>

<?php require __DIR__ . '/nav.php' ?>
<div class="row g-3">
  <?php foreach ($stats as $label => $value): ?>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted"><?= e($label) ?></small><span class="h3"><?= e($value) ?></span></div></div>
  <?php endforeach ?>
</div>

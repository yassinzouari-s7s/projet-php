<?php require __DIR__ . '/nav.php' ?>
<div class="row g-3">
  <?php foreach ($stats as $label => $value): ?>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted"><?= e($label) ?></small><span class="h3"><?= e($value) ?></span></div></div>
  <?php endforeach ?>
</div>

<div class="card card-body mt-4">
  <h2 class="h5">Produits les plus vendus</h2>
  <?php foreach ($top as $t): ?>
    <div class="mb-2">
      <div class="d-flex justify-content-between"><span><?= e($t['name']) ?></span><strong><?= (int) $t['sold'] ?></strong></div>
      <div class="progress"><div class="progress-bar bg-warning" style="width: <?= round(100 * $t['sold'] / $top[0]['sold']) ?>%"></div></div>
    </div>
  <?php endforeach ?>
  <?php if (!$top): ?><p class="text-muted mb-0">Aucune vente validée pour le moment.</p><?php endif ?>
</div>

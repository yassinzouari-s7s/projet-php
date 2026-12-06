<?php require __DIR__ . '/nav.php' ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <a class="btn btn-brand" href="<?= url('admin/products/form') ?>">+ Nouveau produit</a>
  <form method="get" action="index.php" class="d-flex gap-2">
    <input type="hidden" name="r" value="admin/products">
    <input type="search" class="form-control" name="q" placeholder="Nom ou référence" value="<?= e($q) ?>">
    <button class="btn btn-outline-secondary">Rechercher</button>
  </form>
</div>
<?php if (!$products): ?><p class="text-muted">Aucun produit trouvé.</p><?php endif ?>
<div class="table-responsive">
<table class="table align-middle bg-white">
  <thead><tr><th>Réf.</th><th>Désignation</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Dispo</th><th>Promo</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><?= e($p['reference']) ?></td><td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td>
      <td><?= price($p['price']) ?></td><td><?= (int) $p['stock'] ?></td>
      <td><?= $p['is_available'] ? 'Oui' : 'Non' ?></td><td><?= $p['is_promo'] ? 'Oui' : 'Non' ?></td>
      <td class="d-flex gap-1">
        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/products/form', ['id' => $p['id']]) ?>">Modifier</a>
        <form method="post" action="<?= url('admin/products/delete') ?>" data-confirm="Supprimer ce produit ?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
  </tbody>
</table>
</div>
<?php if ($pages > 1): ?>
<nav aria-label="Pages"><ul class="pagination justify-content-center">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= url('admin/products', ['q' => $q, 'page' => $i]) ?>"><?= $i ?></a></li>
  <?php endfor ?>
</ul></nav>
<?php endif ?>

<?php require __DIR__ . '/nav.php' ?>
<a class="btn btn-brand mb-3" href="<?= url('admin/products/form') ?>">+ Nouveau produit</a>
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

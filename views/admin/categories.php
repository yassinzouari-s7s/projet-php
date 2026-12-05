<?php require __DIR__ . '/nav.php' ?>
<div class="row g-4">
  <div class="col-md-4">
    <form method="post" action="<?= url('admin/categories/save') ?>" class="card card-body">
      <?= csrf_field() ?>
      <h2 class="h5"><?= $edit ? 'Modifier' : 'Ajouter' ?> une catégorie</h2>
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <input class="form-control mb-2" name="code" placeholder="Code" required value="<?= e($edit['code'] ?? '') ?>">
      <input class="form-control mb-2" name="name" placeholder="Nom" required value="<?= e($edit['name'] ?? '') ?>">
      <textarea class="form-control mb-2" name="description" placeholder="Description"><?= e($edit['description'] ?? '') ?></textarea>
      <button class="btn btn-brand">Enregistrer</button>
    </form>
  </div>
  <div class="col-md-8">
    <table class="table align-middle bg-white">
      <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($categories as $c): ?>
        <tr><td><?= e($c['code']) ?></td><td><?= e($c['name']) ?></td><td><?= e($c['description']) ?></td>
          <td class="d-flex gap-1">
            <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/categories', ['id' => $c['id']]) ?>">Modifier</a>
            <form method="post" action="<?= url('admin/categories/delete') ?>" data-confirm="Supprimer cette catégorie ?">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
          </td></tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/nav.php'; $p = $product; ?>
<form method="post" action="<?= url('admin/products/save') ?>" enctype="multipart/form-data" class="card card-body">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= e($p['id'] ?? '') ?>">
  <div class="row g-3">
    <div class="col-md-3"><label class="form-label">Référence</label><input class="form-control" name="reference" required value="<?= e($p['reference'] ?? '') ?>"></div>
    <div class="col-md-5"><label class="form-label">Désignation</label><input class="form-control" name="name" required value="<?= e($p['name'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Catégorie</label>
      <select class="form-select" name="category_id" required>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($p['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?>
      </select></div>
    <div class="col-md-3"><label class="form-label">Prix (DT)</label><input class="form-control" type="number" step="0.001" min="0.001" name="price" required value="<?= e($p['price'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Ancien prix (si promo)</label><input class="form-control" type="number" step="0.001" min="0" name="old_price" value="<?= e($p['old_price'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Stock</label><input class="form-control" type="number" min="0" name="stock" required value="<?= e($p['stock'] ?? 0) ?>"></div>
    <div class="col-md-3"><label class="form-label">Photo</label><input class="form-control" type="file" name="photo" accept="image/jpeg,image/png,image/webp"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($p['description'] ?? '') ?></textarea></div>
    <div class="col-12">
      <label class="me-3"><input type="checkbox" name="is_available" <?= ($p['is_available'] ?? 1) ? 'checked' : '' ?>> Disponible</label>
      <label><input type="checkbox" name="is_promo" <?= !empty($p['is_promo']) ? 'checked' : '' ?>> En promotion</label>
    </div>
  </div>
  <button class="btn btn-brand mt-3 align-self-start">Enregistrer</button>
</form>

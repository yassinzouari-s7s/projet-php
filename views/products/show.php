<div class="row g-4">
  <div class="col-md-5"><img class="img-fluid rounded-4 shadow-sm w-100" src="images/products/<?= e($product['photo']) ?>" alt="<?= e($product['name']) ?>"></div>
  <div class="col-md-7">
    <small class="text-muted"><?= e($product['category']) ?> · Réf. <?= e($product['reference']) ?></small>
    <h1 class="h3"><?= e($product['name']) ?></h1>
    <?php if ($product['is_promo']): ?><span class="badge text-bg-danger">Promo</span><?php endif ?>
    <p class="h4 brand-text my-3"><?= price($product['price']) ?>
      <?php if ($product['is_promo'] && $product['old_price'] > $product['price']): ?><del class="old-price"><?= price($product['old_price']) ?></del><?php endif ?></p>
    <p><?= nl2br(e($product['description'])) ?></p>
    <?php if ($product['is_available'] && $product['stock'] > 0): ?>
      <p class="text-success">En stock : <?= (int) $product['stock'] ?></p>
      <div class="input-group quantity-group">
        <input id="qty" type="number" class="form-control" value="1" min="1" max="<?= (int) $product['stock'] ?>" aria-label="Quantité">
        <button class="btn btn-brand add-to-cart" data-id="<?= $product['id'] ?>">Ajouter au panier</button>
      </div>
    <?php else: ?><p class="text-danger">Produit indisponible.</p><?php endif ?>
  </div>
</div>

<?php if (!array_filter($filters) && $page === 1): // accueil uniquement ?>
  <div class="hero rounded-4 p-4 p-md-5 mb-4 text-white">
    <h1 class="display-6 fw-bold">Bienvenue chez <?= e(shop_name()) ?></h1>
    <p class="lead">Découvrez nos produits et nos promotions.</p>
    <a class="btn btn-light fw-semibold" href="<?= url('', ['promo' => 1]) ?>">Voir les promotions</a>
  </div>
  <div class="row g-3 mb-4">
    <?php foreach ($categories as $c): ?>
      <div class="col-6 col-md-4">
        <a class="card card-body h-100 text-decoration-none product-card category-card" href="<?= url('', ['category' => $c['id']]) ?>">
          <span class="h6 brand-text mb-1"><?= e($c['name']) ?></span>
          <small class="text-muted"><?= e($c['description']) ?></small>
        </a>
      </div>
    <?php endforeach ?>
  </div>
<?php endif ?>

<form id="filters" class="row g-2 mb-4" method="get" action="index.php">
  <input type="hidden" name="r" value="">
  <div class="col-md-4"><input class="form-control" type="search" name="q" placeholder="Rechercher (nom ou référence)" value="<?= e($filters['q']) ?>"></div>
  <div class="col-md-3">
    <select class="form-select" name="category">
      <option value="">Toutes les catégories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $filters['category'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach ?>
    </select>
  </div>
  <div class="col-md-3">
    <select class="form-select" name="sort">
      <option value="">Plus récents</option>
      <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Prix croissant</option>
      <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
    </select>
  </div>
  <div class="col-md-2 form-check form-switch align-self-center ms-2">
    <input class="form-check-input" type="checkbox" name="promo" value="1" id="promo" <?= $filters['promo'] ? 'checked' : '' ?>>
    <label class="form-check-label" for="promo">En promo</label>
  </div>
  <noscript><div class="col-12"><button class="btn btn-brand">Filtrer</button></div></noscript>
</form>

<div id="products" class="row g-3">
  <?php foreach ($products as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card h-100 product-card">
        <a href="<?= url('product', ['id' => $p['id']]) ?>"><img src="images/products/<?= e($p['photo']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>"></a>
        <?php if ($p['is_promo']): ?><span class="badge text-bg-danger promo">Promo</span><?php endif ?>
        <div class="card-body d-flex flex-column">
          <small class="text-muted"><?= e($p['category']) ?></small>
          <a class="card-title h6 text-dark text-decoration-none" href="<?= url('product', ['id' => $p['id']]) ?>"><?= e($p['name']) ?></a>
          <p class="fw-bold brand-text mt-auto"><?= price($p['price']) ?>
            <?php if ($p['is_promo'] && $p['old_price'] > $p['price']): ?><del class="old-price"><?= price($p['old_price']) ?></del><?php endif ?></p>
          <button class="btn btn-brand btn-sm add-to-cart" data-id="<?= $p['id'] ?>" <?= $p['stock'] < 1 ? 'disabled' : '' ?>><?= $p['stock'] < 1 ? 'Rupture' : 'Ajouter au panier' ?></button>
        </div>
      </div>
    </div>
  <?php endforeach ?>
  <?php if (!$products): ?><p class="text-muted">Aucun produit trouvé.</p><?php endif ?>
</div>

<nav aria-label="Pages"><ul id="pagination" class="pagination justify-content-center mt-4">
  <?php for ($i = 1; $pages > 1 && $i <= $pages; $i++): ?>
    <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" data-page="<?= $i ?>" href="<?= url('', array_filter($filters) + ['page' => $i]) ?>"><?= $i ?></a></li>
  <?php endfor ?>
</ul></nav>

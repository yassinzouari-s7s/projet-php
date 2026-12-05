<ul class="nav nav-pills mb-4">
  <?php foreach (['admin' => 'Tableau de bord', 'admin/products' => 'Produits', 'admin/categories' => 'Catégories', 'admin/orders' => 'Commandes'] as $route => $label): ?>
    <li class="nav-item"><a class="nav-link <?= ($_GET['r'] ?? '') === $route ? 'active' : '' ?>" href="<?= url($route) ?>"><?= $label ?></a></li>
  <?php endforeach ?>
</ul>

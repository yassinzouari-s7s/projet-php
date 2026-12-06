</main>
<footer class="bg-dark text-white-50 pt-4 pb-3 mt-4">
  <div class="container">
    <div class="row g-3">
      <div class="col-md-6"><h2 class="h6 text-white"><?= e(shop_name()) ?></h2><p class="mb-0">Votre boutique en ligne.</p></div>
      <div class="col-md-3"><h2 class="h6 text-white">Boutique</h2>
        <a class="d-block link-light" href="<?= url('') ?>">Catalogue</a>
        <a class="d-block link-light" href="<?= url('', ['promo' => 1]) ?>">Promotions</a></div>
      <div class="col-md-3"><h2 class="h6 text-white">Mon espace</h2>
        <a class="d-block link-light" href="<?= url('cart') ?>">Panier</a>
        <a class="d-block link-light" href="<?= url('orders') ?>">Mes commandes</a></div>
    </div>
  </div>
</footer>
<div id="toast" class="shop-toast" role="status"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>

<h1 class="h3">Mon panier</h1>
<div id="cart-empty" class="alert alert-info d-none">Votre panier est vide. <a href="<?= url('') ?>">Voir le catalogue</a></div>
<div id="cart-content" class="d-none">
  <div class="table-responsive">
    <table class="table align-middle bg-white">
      <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th><th></th></tr></thead>
      <tbody id="cart-body"></tbody>
      <tfoot><tr><th colspan="3" class="text-end">Total</th><th id="cart-total" colspan="2"></th></tr></tfoot>
    </table>
  </div>
  <?php if (current_user()): ?>
    <form method="post" action="<?= url('order/checkout') ?>" class="card card-body col-md-6">
      <?= csrf_field() ?>
      <h2 class="h5">Livraison</h2>
      <input class="form-control mb-2" name="address" placeholder="Adresse de livraison" maxlength="255" required>
      <input class="form-control mb-2" name="phone" placeholder="Téléphone (8 chiffres)" pattern="\+?[0-9 ]{8,15}" required>
      <button class="btn btn-brand">Passer la commande</button>
    </form>
  <?php else: ?>
    <p class="alert alert-warning"><a href="<?= url('login') ?>">Connectez-vous</a> ou <a href="<?= url('register') ?>">inscrivez-vous</a> pour commander.</p>
  <?php endif ?>
</div>

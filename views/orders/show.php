<h1 class="h3">Commande n° <?= (int) $order['id'] ?></h1>
<p>
  Passée le <?= e($order['created_at']) ?> · Statut : <strong><?= Order::STATUS[$order['status']] ?></strong><br>
  Livraison à : <?= e($order['address']) ?> (<?= e($order['phone']) ?>)
  <?php if ($order['delivery_date']): ?><br>Date de livraison prévue : <?= e(date('d/m/Y', strtotime($order['delivery_date']))) ?><?php endif ?>
</p>
<div class="table-responsive">
  <table class="table bg-white">
    <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th></tr></thead>
    <tbody>
    <?php foreach ($order['items'] as $i): ?>
      <tr><td><?= e($i['product_name']) ?></td><td><?= price($i['price']) ?></td><td><?= (int) $i['quantity'] ?></td><td><?= price($i['price'] * $i['quantity']) ?></td></tr>
    <?php endforeach ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= price($order['total']) ?></th></tr></tfoot>
  </table>
</div>
<a href="<?= url('orders') ?>">Retour à mes commandes</a>

<?php require __DIR__ . '/nav.php' ?>
<h1 class="h4">Commande n° <?= $order['id'] ?> — <?= Order::STATUS[$order['status']] ?></h1>
<p><?= e($order['client']) ?> (<?= e($order['email']) ?>) · <?= e($order['phone']) ?><br><?= e($order['address']) ?></p>
<table class="table bg-white">
  <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th></tr></thead>
  <tbody>
  <?php foreach ($order['items'] as $i): ?>
    <tr><td><?= e($i['product_name']) ?></td><td><?= price($i['price']) ?></td><td><?= (int) $i['quantity'] ?></td><td><?= price($i['price'] * $i['quantity']) ?></td></tr>
  <?php endforeach ?>
  </tbody>
  <tfoot><tr><th colspan="3">Total</th><th><?= price($order['total']) ?></th></tr></tfoot>
</table>
<?php $form = static fn (string $status, string $label, string $class, string $extra = '') =>
    '<form method="post" action="' . url('admin/order/status') . '" class="d-flex gap-2">' . csrf_field() .
    '<input type="hidden" name="id" value="' . (int) $order['id'] . '"><input type="hidden" name="status" value="' . $status . '">' .
    $extra . '<button class="btn ' . $class . '">' . $label . '</button></form>'; ?>
<div class="d-flex flex-wrap gap-3">
  <?php if ($order['status'] === 'en_attente'): ?>
    <?= $form('validee', 'Valider et prévenir le client', 'btn-success', '<input type="date" class="form-control" name="delivery_date" min="' . date('Y-m-d') . '" required>') ?>
  <?php endif ?>
  <?php if ($order['status'] === 'validee'): ?><?= $form('livree', 'Marquer livrée', 'btn-primary') ?><?php endif ?>
  <?php if (in_array($order['status'], ['en_attente', 'validee'], true)): ?><?= $form('annulee', 'Annuler', 'btn-outline-danger') ?><?php endif ?>
</div>

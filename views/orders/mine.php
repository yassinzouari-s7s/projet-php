<h1 class="h3">Mes commandes</h1>
<table class="table bg-white">
  <thead><tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th><th>Livraison</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= e($o['created_at']) ?></td><td><?= price($o['total']) ?></td>
        <td><?= Order::STATUS[$o['status']] ?></td><td><?= e($o['delivery_date'] ?? '—') ?></td>
        <td><a class="btn btn-sm btn-outline-secondary" href="<?= url('order', ['id' => $o['id']]) ?>">Détails</a></td></tr>
  <?php endforeach ?>
  </tbody>
</table>

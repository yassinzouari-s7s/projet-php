<?php require __DIR__ . '/nav.php' ?>
<table class="table bg-white">
  <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= e($o['client']) ?></td><td><?= e($o['created_at']) ?></td><td><?= price($o['total']) ?></td>
        <td><?= Order::STATUS[$o['status']] ?></td><td><a href="<?= url('admin/order', ['id' => $o['id']]) ?>">Détails</a></td></tr>
  <?php endforeach ?>
  </tbody>
</table>

<h1 class="h3">Mes commandes</h1>
<table class="table bg-white">
  <thead><tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th><th>Livraison</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= e($o['created_at']) ?></td><td><?= price($o['total']) ?></td>
        <td><?= Order::STATUS[$o['status']] ?></td><td><?= e($o['delivery_date'] ?? '—') ?></td></tr>
  <?php endforeach ?>
  </tbody>
</table>

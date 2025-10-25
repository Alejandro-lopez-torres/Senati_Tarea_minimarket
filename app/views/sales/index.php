<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Ventas</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>sales/create">Nueva</a>
  <table>
    <thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Total</th><th></th></tr></thead>
    <tbody>
      <?php foreach($sales as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td><td><?= htmlspecialchars($s['customer_name']) ?></td>
          <td><?= htmlspecialchars($s['sale_date']) ?></td><td><?= htmlspecialchars($s['total_amount']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>sales/edit/<?= $s['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>sales/delete/<?= $s['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

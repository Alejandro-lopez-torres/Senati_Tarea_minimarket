<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Venta</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Cliente</label>
    <select name="customer_id" required>
      <?php foreach($customers as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$sale['customer_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Fecha</label><input type="date" name="sale_date" value="<?= htmlspecialchars($sale['sale_date']) ?>" required>
    <label>Total</label><input type="number" step="0.01" name="total_amount" value="<?= htmlspecialchars($sale['total_amount']) ?>" required>
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Cliente</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" value="<?= htmlspecialchars($customer['name']) ?>" required>
    <label>Teléfono</label><input name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>">
    <label>Dirección</label><input name="address" value="<?= htmlspecialchars($customer['address']) ?>">
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

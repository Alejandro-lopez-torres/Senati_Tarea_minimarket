<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Nuevo Producto</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Categoría</label>
    <select name="category_id" required>
      <?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Nombre</label><input name="name" required>
    <label>Descripción</label><input name="description">
    <label>Precio</label><input type="number" step="0.01" name="price" required>
    <label>Stock</label><input type="number" name="stock" required>
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

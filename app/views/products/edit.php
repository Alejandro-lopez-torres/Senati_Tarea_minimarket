<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Producto</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Categoría</label>
    <select name="category_id" required>
      <?php foreach($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id']==$product['category_id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Nombre</label><input name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    <label>Descripción</label><input name="description" value="<?= htmlspecialchars($product['description']) ?>">
    <label>Precio</label><input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
    <label>Stock</label><input type="number" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" required>
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

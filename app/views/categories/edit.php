<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Categoría</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
    <label>Descripción</label><textarea name="description"><?= htmlspecialchars($category['description']) ?></textarea>
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

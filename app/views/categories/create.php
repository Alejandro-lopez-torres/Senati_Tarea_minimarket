<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Nueva Categoría</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" required>
    <label>Descripción</label><textarea name="description"></textarea>
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

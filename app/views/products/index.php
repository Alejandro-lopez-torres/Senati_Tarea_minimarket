<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Productos</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>products/create">Nuevo</a>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Descripción</th><th>Precio</th><th>Stock</th><th></th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars($p['category_name']) ?></td>
          <td><?= htmlspecialchars($p['description']) ?></td><td><?= htmlspecialchars($p['price']) ?></td>
          <td><?= htmlspecialchars($p['stock']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>products/edit/<?= $p['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>products/delete/<?= $p['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

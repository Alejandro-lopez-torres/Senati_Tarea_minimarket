<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Categorías</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>categories/create">Nueva</a>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th></th></tr></thead>
    <tbody>
      <?php foreach($categories as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td><td><?= htmlspecialchars($c['name']) ?></td><td><?= htmlspecialchars($c['description']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>categories/edit/<?= $c['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>categories/delete/<?= $c['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

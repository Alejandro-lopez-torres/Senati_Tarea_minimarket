<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Clientes</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>customers/create">Nuevo</a>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th></th></tr></thead>
    <tbody>
      <?php foreach($customers as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td><td><?= htmlspecialchars($c['name']) ?></td><td><?= htmlspecialchars($c['phone']) ?></td>
          <td><?= htmlspecialchars($c['email']) ?></td><td><?= htmlspecialchars($c['address']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>customers/edit/<?= $c['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>customers/delete/<?= $c['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

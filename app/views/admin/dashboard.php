<?php require __DIR__ . '/../_layout_header.php'; ?>
<h1>Panel de Administración</h1>
<div class="grid four">
  <div class="stat">Productos <span><?= $stats['products'] ?></span></div>
  <div class="stat">Categorías <span><?= $stats['categories'] ?></span></div>
  <div class="stat">Clientes <span><?= $stats['customers'] ?></span></div>
  <div class="stat">Ventas <span><?= $stats['sales'] ?></span></div>
</div>
<div class="card">
  <h2>Accesos Directos</h2>
  <nav class="chips">
    <a class="chip" href="<?= Config::BASE_URL ?>products">Gestionar Productos</a>
    <a class="chip" href="<?= Config::BASE_URL ?>categories">Gestionar Categorías</a>
    <a class="chip" href="<?= Config::BASE_URL ?>customers">Gestionar Clientes</a>
    <a class="chip" href="<?= Config::BASE_URL ?>sales">Gestionar Ventas</a>
  </nav>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
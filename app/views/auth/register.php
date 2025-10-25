<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card auth-card">
  <h1>Registro de Usuario</h1>
  <?php if(!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" action="<?= Config::BASE_URL ?>auth/register">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" required>
    <label>Email</label><input type="email" name="email" required>
    <label>Contraseña</label><input type="password" name="password" required minlength="6">
    <label>Rol</label>
    <select name="role">
      <option value="customer">Cliente</option>
      <option value="admin">Administrador</option>
      <option value="cashier">Cajero</option>
    </select>
    <button type="submit">Registrarme</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>

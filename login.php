<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="tarjeta-formulario">
      <span class="hero-etiqueta">Bienvenido de nuevo</span>
      <h1 class="h2 mb-3">Iniciar sesión</h1>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
      <?php endif; ?>
      <form method="post" novalidate>
        <?= csrf_input() ?>
        <div class="mb-3">
          <label class="form-label" for="correo">Correo</label>
          <input type="email" name="correo" id="correo" class="form-control" required autocomplete="email">
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Contraseña</label>
          <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
        </div>
        <button class="btn btn-dark w-100">Entrar</button>
      </form>
      <p class="mt-3 mb-0 text-center">¿No tienes cuenta?
        <a href="<?= h(BASE) ?>?c=auth&amp;a=registro">Regístrate aquí</a></p>
      <div class="mt-3 small text-muted">
        Prueba: <code>admin@estiloleon.com</code> / <code>admin123</code>
      </div>
    </div>
  </div>
</div>

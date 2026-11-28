<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="tarjeta-formulario">
      <span class="hero-etiqueta">Únete a la comunidad</span>
      <h1 class="h2 mb-3">Crear cuenta</h1>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
      <?php endif; ?>
      <form method="post" novalidate>
        <?= csrf_input() ?>
        <div class="mb-3">
          <label class="form-label" for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" class="form-control" required
                 minlength="2" maxlength="100" autocomplete="name"
                 value="<?= h($valores['nombre'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label" for="correo">Correo</label>
          <input type="email" name="correo" id="correo" class="form-control" required
                 autocomplete="email" value="<?= h($valores['correo'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Contraseña</label>
          <input type="password" name="password" id="password" class="form-control"
                 minlength="6" required autocomplete="new-password">
          <div class="form-text">Mínimo 6 caracteres.</div>
        </div>
        <button class="btn btn-dark w-100">Registrarme</button>
      </form>
      <p class="mt-3 mb-0 text-center">¿Ya tienes cuenta?
        <a href="<?= h(BASE) ?>?c=auth&amp;a=login">Inicia sesión</a></p>
    </div>
  </div>
</div>

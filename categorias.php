<?php $seccion = 'categorias'; require __DIR__ . '/_nav.php'; ?>
<h1 class="h3">Categorías</h1>

<div class="row g-4 mt-1">
  <div class="col-md-5">
    <div class="card sombra-suave">
      <div class="card-body">
        <h2 class="h5">Nueva categoría</h2>
        <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=guardarCategoria">
          <?= csrf_input() ?>
          <div class="mb-3">
            <label class="form-label" for="nombre">Nombre</label>
            <input class="form-control" type="text" id="nombre" name="nombre" required minlength="2" maxlength="80"
                   placeholder="Ej.: Accesorios">
          </div>
          <button class="btn btn-dark w-100" type="submit">Crear categoría</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card sombra-suave">
      <div class="card-body">
        <h2 class="h5">Categorías existentes</h2>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Nombre</th><th>Productos</th><th>Acciones</th></tr></thead>
            <tbody>
              <?php foreach ($categorias as $cat): ?>
                <tr>
                  <td>
                    <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=guardarCategoria" class="d-flex gap-2">
                      <?= csrf_input() ?>
                      <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                      <input class="form-control form-control-sm" type="text" name="nombre"
                             value="<?= h($cat['nombre']) ?>" maxlength="80" required>
                      <button class="btn btn-sm btn-outline-dark" type="submit">Guardar</button>
                    </form>
                  </td>
                  <td><?= (int) $cat['total_productos'] ?></td>
                  <td>
                    <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=eliminarCategoria"
                          onsubmit="return confirmarAccion(this, '¿Eliminar esta categoría?');">
                      <?= csrf_input() ?>
                      <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$categorias): ?>
                <tr><td colspan="3" class="text-muted">No hay categorías.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

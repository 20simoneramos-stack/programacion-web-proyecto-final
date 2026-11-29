<?php $seccion = 'productos'; require __DIR__ . '/_nav.php'; ?>
<h1 class="h3"><?= $producto ? 'Editar producto' : 'Nuevo producto' ?></h1>

<div class="card sombra-suave mt-3">
  <div class="card-body">
    <form method="post" enctype="multipart/form-data" action="<?= h(BASE) ?>?c=admin&amp;a=guardar">
      <?= csrf_input() ?>
      <?php if ($producto): ?>
        <input type="hidden" name="id" value="<?= (int) $producto['id'] ?>">
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label" for="nombre">Nombre *</label>
          <input class="form-control" type="text" id="nombre" name="nombre" required minlength="2" maxlength="120"
                 value="<?= h($producto['nombre'] ?? '') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label" for="precio">Precio *</label>
          <input class="form-control" type="number" id="precio" name="precio" required min="0" step="0.01"
                 value="<?= $producto ? number_format((float) $producto['precio'], 2, '.', '') : '' ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="id_categoria">Categoría *</label>
          <select class="form-select" id="id_categoria" name="id_categoria" required>
            <option value="">Selecciona una categoría</option>
            <?php foreach ($categorias as $cat): ?>
              <option value="<?= (int) $cat['id'] ?>"
                <?= ($producto && (int) $producto['id_categoria'] === (int) $cat['id']) ? 'selected' : '' ?>>
                <?= h($cat['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="precio_anterior">Precio anterior (opcional)</label>
          <input class="form-control" type="number" id="precio_anterior" name="precio_anterior" min="0" step="0.01"
                 value="<?= $producto && !empty($producto['precio_anterior']) ? number_format((float) $producto['precio_anterior'], 2, '.', '') : '' ?>">
          <div class="form-text">Se usa para mostrar la etiqueta "Oferta" (array de datos del producto).</div>
        </div>
        <div class="col-12">
          <label class="form-label" for="descripcion">Descripción</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="500"><?= h($producto['descripcion'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="imagen">Imagen (JPG, PNG, WEBP o GIF; máx. 2 MB)</label>
          <input class="form-control" type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
          <?php if ($producto): ?>
            <div class="form-text">Si no eliges imagen se conserva la actual.</div>
          <?php endif; ?>
        </div>
        <?php if ($producto): ?>
          <div class="col-md-6 text-center">
            <img class="mini-imagen-grande" src="<?= h(URL_IMGS . ($producto['imagen'] ?: 'producto-generico.svg')) ?>" alt="Imagen actual">
          </div>
        <?php endif; ?>
      </div>

      <h2 class="h5 mt-4">Tallas y stock</h2>
      <p class="small text-muted">Deja el stock en 0 si la talla está agotada. Puedes cambiar el nombre de la talla.</p>
      <div class="row g-3">
        <?php foreach (['CH', 'M', 'G', 'XG'] as $talla): ?>
          <?php $fila = $tallas[$talla] ?? ['talla' => $talla, 'color' => '', 'stock' => 0]; ?>
          <div class="col-md-3">
            <div class="borde-talla">
              <label class="form-label small">Talla</label>
              <input class="form-control form-control-sm" type="text" name="tallas[]" maxlength="10"
                     value="<?= h($fila['talla']) ?>">
              <label class="form-label small mt-2">Color</label>
              <input class="form-control form-control-sm" type="text" name="colores[]" maxlength="30"
                     value="<?= h($fila['color']) ?>">
              <label class="form-label small mt-2">Stock</label>
              <input class="form-control form-control-sm" type="number" name="stocks[]" min="0" max="999"
                     value="<?= (int) $fila['stock'] ?>">
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-dark" type="submit">Guardar producto</button>
        <a class="btn btn-outline-secondary" href="<?= h(BASE) ?>?c=admin&amp;a=productos">Cancelar</a>
      </div>
    </form>
  </div>
</div>

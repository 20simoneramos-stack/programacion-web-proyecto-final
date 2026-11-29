<?php $seccion = 'productos'; require __DIR__ . '/_nav.php'; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
  <h1 class="h3">Productos</h1>
  <a class="btn btn-dark" href="<?= h(BASE) ?>?c=admin&amp;a=nuevo">+ Nuevo producto</a>
</div>

<div class="table-responsive mt-3">
  <table class="table align-middle">
    <thead><tr><th>Imagen</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock por talla</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><img class="mini-imagen" src="<?= h(URL_IMGS . ($p['imagen'] ?: 'producto-generico.svg')) ?>" alt=""></td>
          <td><strong><?= h($p['nombre']) ?></strong></td>
          <td><?= h($p['categoria'] ?? '—') ?></td>
          <td>$<?= number_format((float) $p['precio'], 2) ?></td>
          <td>
            <?php if (!$p['tallas']): ?><span class="text-muted small">Sin tallas</span><?php endif; ?>
            <?php foreach ($p['tallas'] as $t): ?>
              <span class="chip-talla <?= (int) $t['stock'] < 1 ? 'sin-stock' : '' ?>">
                <?= h($t['talla']) ?>: <?= (int) $t['stock'] ?>
              </span>
            <?php endforeach; ?>
          </td>
          <td class="acciones">
            <a class="btn btn-sm btn-outline-dark" href="<?= h(BASE) ?>?c=admin&amp;a=editar&amp;id=<?= (int) $p['id'] ?>">Editar</a>
            <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=eliminar" class="d-inline"
                  onsubmit="return confirmarAccion(this, '¿Eliminar este producto?');">
              <?= csrf_input() ?>
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$productos): ?>
        <tr><td colspan="6" class="text-center text-muted">No hay productos todavía.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php $seccion = 'pedidos'; require __DIR__ . '/_nav.php'; ?>
<section class="cabecera-categoria">
  <span class="hero-etiqueta"> administración</span>
  <h1>Pedido #<?= (int) $pedido['id'] ?></h1>
  <p class="mb-0"><?= h($pedido['cliente']) ?> · <?= h($pedido['correo']) ?> · <?= h($pedido['fecha']) ?></p>
</section>

<div class="row g-4 mt-2">
  <div class="col-lg-8">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Producto</th><th>Talla</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
        <tbody>
          <?php foreach ($detalles as $d): ?>
            <tr>
              <td><?= h($d['producto'] ?? 'Producto eliminado') ?></td>
              <td><?= h($d['talla']) ?></td>
              <td>$<?= number_format((float) $d['precio'], 2) ?></td>
              <td><?= (int) $d['cantidad'] ?></td>
              <td>$<?= number_format((float) $d['precio'] * (int) $d['cantidad'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th colspan="4" class="text-end">Total</th>
          <th>$<?= number_format((float) $pedido['total'], 2) ?></th></tr></tfoot>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="resumen-carrito">
      <h2 class="h5">Cambiar estado</h2>
      <p>Estado actual: <span class="estado estado-<?= h($pedido['estado']) ?>"><?= h($pedido['estado']) ?></span></p>
      <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=cambiarEstado">
        <?= csrf_input() ?>
        <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
        <select class="form-select mb-3" name="estado">
          <?php foreach (Pedido::ESTADOS as $estado): ?>
            <option value="<?= h($estado) ?>" <?= $pedido['estado'] === $estado ? 'selected' : '' ?>><?= h(ucfirst($estado)) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-dark w-100" type="submit">Guardar estado</button>
      </form>
      <a class="btn btn-outline-secondary w-100 mt-2" href="<?= h(BASE) ?>?c=admin&amp;a=pedidos">Volver a pedidos</a>
    </div>
  </div>
</div>

<section class="cabecera-categoria">
  <span class="hero-etiqueta">Detalle</span>
  <h1>Pedido #<?= (int) $pedido['id'] ?></h1>
  <p class="mb-0">Realizado el <?= h($pedido['fecha']) ?> por <?= h($pedido['cliente']) ?>.
    Estado: <span class="estado estado-<?= h($pedido['estado']) ?>"><?= h($pedido['estado']) ?></span></p>
</section>

<div class="table-responsive mt-4">
  <table class="table align-middle">
    <thead><tr><th>Producto</th><th>Talla</th><th>Precio unitario</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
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
    <tfoot>
      <tr><th colspan="4" class="text-end">Total</th>
        <th>$<?= number_format((float) $pedido['total'], 2) ?></th></tr>
    </tfoot>
  </table>
</div>
<a class="btn btn-outline-dark" href="<?= h(BASE) ?>?c=<?= ($_SESSION['usuario']['rol'] ?? '') === 'admin' ? 'admin&amp;a=pedidos' : 'pedido&amp;a=mis' ?>">Volver</a>

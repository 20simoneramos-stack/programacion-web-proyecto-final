<section class="cabecera-categoria">
  <span class="hero-etiqueta">Tu cuenta</span>
  <h1>Mis pedidos</h1>
  <p class="mb-0">Consulta el historial y el estado de tus compras.</p>
</section>

<?php if (!$pedidos): ?>
  <div class="alert alert-info mt-4">
    Aún no tienes pedidos. <a href="<?= h(BASE) ?>?c=producto&amp;a=listar">Explora el catálogo</a>.
  </div>
<?php else: ?>
  <div class="table-responsive mt-4">
    <table class="table table-hover align-middle">
      <thead><tr><th>Pedido</th><th>Fecha</th><th>Artículos</th><th>Total</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($pedidos as $pedido): ?>
          <tr>
            <td>#<?= (int) $pedido['id'] ?></td>
            <td><?= h($pedido['fecha']) ?></td>
            <td><?= (int) $pedido['articulos'] ?></td>
            <td>$<?= number_format((float) $pedido['total'], 2) ?></td>
            <td><span class="estado estado-<?= h($pedido['estado']) ?>"><?= h($pedido['estado']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-dark" href="<?= h(BASE) ?>?c=pedido&amp;a=ver&amp;id=<?= (int) $pedido['id'] ?>">Ver detalle</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

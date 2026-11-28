<?php $seccion = 'pedidos'; require __DIR__ . '/_nav.php'; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
  <h1 class="h3">Pedidos</h1>
  <form class="d-flex gap-2 align-items-center" method="get" action="<?= h(BASE) ?>">
    <input type="hidden" name="c" value="admin"><input type="hidden" name="a" value="pedidos">
    <label class="small text-muted" for="estado">Filtrar:</label>
    <select class="form-select form-select-sm w-auto" id="estado" name="estado" onchange="this.form.submit()">
      <option value="">Todos</option>
      <?php foreach (Pedido::ESTADOS as $estado): ?>
        <option value="<?= h($estado) ?>" <?= $estadoFiltro === $estado ? 'selected' : '' ?>><?= h($estado) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</div>

<div class="table-responsive mt-3">
  <table class="table align-middle">
    <thead><tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Artículos</th><th>Total</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($pedidos as $pedido): ?>
        <tr>
          <td>#<?= (int) $pedido['id'] ?></td>
          <td><?= h($pedido['cliente']) ?></td>
          <td><?= h($pedido['fecha']) ?></td>
          <td><?= (int) $pedido['articulos'] ?></td>
          <td>$<?= number_format((float) $pedido['total'], 2) ?></td>
          <td>
            <form method="post" action="<?= h(BASE) ?>?c=admin&amp;a=cambiarEstado" class="d-flex gap-1">
              <?= csrf_input() ?>
              <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
              <select class="form-select form-select-sm w-auto" name="estado">
                <?php foreach (Pedido::ESTADOS as $estado): ?>
                  <option value="<?= h($estado) ?>" <?= $pedido['estado'] === $estado ? 'selected' : '' ?>><?= h(ucfirst($estado)) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-outline-dark" type="submit">Actualizar</button>
            </form>
          </td>
          <td><a class="btn btn-sm btn-outline-dark" href="<?= h(BASE) ?>?c=admin&amp;a=verPedido&amp;id=<?= (int) $pedido['id'] ?>">Ver</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$pedidos): ?>
        <tr><td colspan="7" class="text-muted text-center">No hay pedidos con ese filtro.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<section class="confirmacion">
  <div class="confirmacion-icono">&#10003;</div>
  <h1>¡Pedido confirmado!</h1>
  <p>Tu pedido <strong>#<?= (int) $pedido['id'] ?></strong> fue registrado correctamente.</p>
  <p class="text-muted">Total: <strong>$<?= number_format((float) $pedido['total'], 2) ?></strong>
    · Estado: <?= h($pedido['estado']) ?></p>
  <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
    <a class="btn btn-dark" href="<?= h(BASE) ?>?c=pedido&amp;a=ver&amp;id=<?= (int) $pedido['id'] ?>">Ver mi pedido</a>
    <a class="btn btn-outline-dark" href="<?= h(BASE) ?>?c=producto&amp;a=listar">Seguir comprando</a>
  </div>
</section>
<script>
  // El pedido ya se guardó en la BD: limpiamos el carrito del navegador.
  localStorage.removeItem('estilo_leon_carrito');
</script>

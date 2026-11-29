<?php
/** El carrito se dibuja en el navegador con los datos guardados en localStorage. */
?>
<section class="cabecera-categoria">
  <span class="hero-etiqueta">Tu selección</span>
  <h1>Mi carrito</h1>
  <p class="mb-0">Revisa los artículos, cambia cantidades y confirma tu pedido.</p>
</section>

<div class="row g-4 mt-2">
  <div class="col-lg-8">
    <div id="carrito-vacio" class="alert alert-info d-none">
      Tu carrito está vacío. <a href="<?= h(BASE) ?>?c=producto&amp;a=listar">Ver el catálogo</a>.
    </div>
    <div id="carrito-contenido" class="d-none">
      <div class="table-responsive">
        <table class="table align-middle tabla-carrito">
          <thead><tr>
            <th>Producto</th><th>Talla</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th>
          </tr></thead>
          <tbody id="carrito-filas"></tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="resumen-carrito">
      <h2 class="h5">Resumen</h2>
      <dl class="row mb-0 small">
        <dt class="col-7">Artículos</dt><dd class="col-5 text-end" id="carrito-articulos">0</dd>
        <dt class="col-7">Envío</dt><dd class="col-5 text-end">A calcular</dd>
      </dl>
      <hr>
      <div class="d-flex justify-content-between align-items-center">
        <strong>Total</strong><strong class="h4 mb-0" id="carrito-total">$0.00</strong>
      </div>
      <form id="form-pedido" method="post" action="<?= h(BASE) ?>?c=carrito&amp;a=confirmar" class="mt-3">
        <?= csrf_input() ?>
        <input type="hidden" name="items" id="carrito-items" value="[]">
        <button type="submit" class="btn btn-dark w-100" id="btn-confirmar">Confirmar pedido</button>
      </form>
      <button type="button" class="btn btn-outline-danger w-100 mt-2" id="carrito-vaciar">Vaciar carrito</button>
      <p class="small text-muted mt-3 mb-0">Datos de entrega: <?= h($datos['nombre']) ?> (<?= h($datos['correo']) ?>)</p>
    </div>
  </div>
</div>

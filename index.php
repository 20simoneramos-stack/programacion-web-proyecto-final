<?php $seccion = 'index'; require __DIR__ . '/_nav.php'; ?>
<section class="cabecera-categoria">
  <span class="hero-etiqueta">Área privada</span>
  <h1>Panel de administración</h1>
  <p class="mb-0">Hola, <?= h($_SESSION['usuario']['nombre']) ?>. Aquí tienes el resumen de la tienda.</p>
</section>

<div class="row g-4 mt-2">
  <div class="col-md-6 col-lg-3">
    <div class="tarjeta-estadistica"><div class="numero"><?= (int) $totalProductos ?></div><div>Productos</div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="tarjeta-estadistica"><div class="numero"><?= (int) $totalCategorias ?></div><div>Categorías</div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="tarjeta-estadistica"><div class="numero"><?= (int) $pendientes ?></div><div>Pedidos pendientes</div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="tarjeta-estadistica"><div class="numero">$<?= number_format((float) $ventas, 2) ?></div><div>Ventas registradas</div></div>
  </div>
</div>

<div class="row g-3 mt-2">
  <div class="col-md-4">
    <a class="btn btn-dark w-100 py-3" href="<?= h(BASE) ?>?c=admin&amp;a=nuevo">+ Nuevo producto</a>
  </div>
  <div class="col-md-4">
    <a class="btn btn-outline-dark w-100 py-3" href="<?= h(BASE) ?>?c=admin&amp;a=categorias">Gestionar categorías</a>
  </div>
  <div class="col-md-4">
    <a class="btn btn-outline-dark w-100 py-3" href="<?= h(BASE) ?>?c=admin&amp;a=pedidos">Ver pedidos</a>
  </div>
</div>

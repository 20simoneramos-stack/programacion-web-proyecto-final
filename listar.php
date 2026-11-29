<?php
/**
 * Catálogo: en la portada se muestra el carrusel (alimentado desde la BD)
 * y en las categorías un encabezado + la rejilla de productos.
 */
$primero = $destacados[0] ?? null;
$esAdmin = ($_SESSION['usuario']['rol'] ?? '') === 'admin';
$stockPrimero = 0;
if ($primero) {
    foreach ($primero['tallas'] as $t) {
        if ((int) $t['stock'] > 0) {
            $stockPrimero = min(10, (int) $t['stock']);
            break;
        }
    }
}
$datosCarrusel = [];
foreach ($destacados as $p) {
    $datosCarrusel[] = [
        'id' => (int) $p['id'],
        'nombre' => $p['nombre'],
        'imagen' => URL_IMGS . ($p['imagen'] ?: 'producto-generico.svg'),
        'precio' => (float) $p['precio'],
        'antes' => !empty($p['precio_anterior']) ? (float) $p['precio_anterior'] : null,
        'tallas' => array_values(array_filter($p['tallas'], static fn($t) => (int) $t['stock'] > 0)),
    ];
}
$jsonCarrusel = json_encode($datosCarrusel, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>

<?php if ($categoria === null): ?>
  <section class="hero" id="hero" data-productos='<?= h($jsonCarrusel) ?>'>
    <div class="hero-texto">
      <span class="hero-etiqueta">Nueva colección</span>
      <h1>Viste con confianza.<br>Define tu estilo.</h1>
      <p>Playeras, hoodies y sudaderas de calidad, pensadas para la comodidad de todos los días.</p>
      <button type="button" class="btn btn-light rounded-pill px-4 mt-3" id="hero-agregar"
              <?= $esAdmin ? 'data-solo-clientes="1" disabled' : 'data-agregar' ?>
              data-id="<?= $primero ? (int) $primero['id'] : '' ?>"
              data-talla="" data-nombre="<?= h($primero['nombre'] ?? '') ?>"
              data-precio="<?= $primero ? (float) $primero['precio'] : '' ?>"
              data-max=""><?= $esAdmin ? 'Solo clientes pueden comprar' : 'Agregar al carrito' ?></button>
    </div>

    <div class="hero-centro">
      <img id="camisa" src="<?= h($primero ? ($primero['imagen'] ? URL_IMGS . $primero['imagen'] : URL_IMGS . 'producto-generico.svg') : URL_IMGS . 'producto-generico.svg') ?>"
           alt="<?= h($primero['nombre'] ?? 'Producto destacado') ?>">
      <div class="flechas">
        <button type="button" id="prev" aria-label="Producto anterior">&#8249;</button>
        <button type="button" id="next" aria-label="Producto siguiente">&#8250;</button>
      </div>
      <div class="puntos" id="puntos" aria-hidden="true"></div>
    </div>

    <div class="hero-info">
      <div class="hero-precio" id="precio"><?= $primero ? '$' . number_format((float) $primero['precio'], 2) : '' ?></div>
      <div class="hero-antes" id="antes"><?= !empty($primero['precio_anterior']) ? '$' . number_format((float) $primero['precio_anterior'], 2) : '' ?></div>
      <small>Elige tu talla</small>
      <div class="tallas mt-2" id="tallas"></div>
      <div class="d-flex align-items-center justify-content-end gap-2 mt-3">
        <label class="small mb-0" for="hero-cantidad">Cantidad</label>
        <select id="hero-cantidad" class="form-select form-select-sm hero-cantidad" aria-label="Cantidad"
                <?= $esAdmin ? 'disabled' : '' ?>>
          <?php if ($stockPrimero < 1): ?>
            <option value="0">Agotado</option>
          <?php else: ?>
            <?php for ($n = 1; $n <= $stockPrimero; $n++): ?>
              <option value="<?= $n ?>"><?= $n ?></option>
            <?php endfor; ?>
          <?php endif; ?>
        </select>
      </div>
      <div class="hero-nombre" id="nombre"><?= h($primero['nombre'] ?? '') ?></div>
    </div>
  </section>
<?php else: ?>
  <section class="cabecera-categoria">
    <span class="hero-etiqueta">Colección</span>
    <h1><?= h($categoria['nombre']) ?></h1>
    <p class="mb-0">Descubre nuestra selección de <?= h(mb_strtolower($categoria['nombre'])) ?> y elige tu favorita.</p>
  </section>
<?php endif; ?>

<?php if ($categoria !== null): ?>
  <div class="d-flex flex-wrap gap-2 mb-3 filtro-categorias" aria-label="Filtrar por categoría">
    <a class="btn btn-sm btn-outline-dark"
       href="<?= h(BASE) ?>?c=producto&amp;a=listar">Todos</a>
    <?php foreach ($categorias as $cat): ?>
      <a class="btn btn-sm <?= (int) $categoria['id'] === (int) $cat['id'] ? 'btn-dark' : 'btn-outline-dark' ?>"
         href="<?= h(BASE . '?c=producto&a=categoria&cat=' . rawurlencode($cat['nombre'])) ?>">
        <?= h($cat['nombre']) ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3 mt-4 flex-wrap gap-2">
  <h2 class="titulo-seccion mb-0"><?= $categoria ? 'Productos de ' . h($categoria['nombre']) : 'Nuestros productos' ?></h2>
  <span class="text-muted small"><?= count($productos) ?> producto(s)</span>
</div>

<?php if (!$productos): ?>
  <div class="alert alert-info">Aún no hay productos.</div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
    <?php foreach ($productos as $p): ?>
      <div class="col">
        <?php
        $stockPrimerTalla = 0;
        foreach ($p['tallas'] as $t) {
            if ((int) $t['stock'] > 0) {
                $stockPrimerTalla = min(10, (int) $t['stock']);
                break;
            }
        }
        $agotado = $stockPrimerTalla < 1;
        ?>
        <article class="card card-producto h-100">
          <div class="imagen-producto">
            <img src="<?= h(URL_IMGS . ($p['imagen'] ?: 'producto-generico.svg')) ?>"
                 alt="<?= h($p['nombre']) ?>" loading="lazy">
            <!-- Precio siempre visible sobre la foto (antes quedaba abajo y se cortaba). -->
            <span class="precio-imagen">
              $<?= number_format((float) $p['precio'], 2) ?>
              <?php if (!empty($p['precio_anterior'])): ?>
                <del>$<?= number_format((float) $p['precio_anterior'], 2) ?></del>
              <?php endif; ?>
            </span>
            <?php if (!empty($p['precio_anterior'])): ?>
              <span class="badge oferta">Oferta</span>
            <?php endif; ?>
          </div>
          <div class="card-body d-flex flex-column">
            <span class="categoria-producto"><?= h($p['categoria'] ?? 'Sin categoría') ?></span>
            <h5 class="card-title"><?= h($p['nombre']) ?></h5>
            <p class="card-text small text-muted"><?= h($p['descripcion'] ?? '') ?></p>
            <div class="precio-producto mt-auto">
              $<?= number_format((float) $p['precio'], 2) ?>
              <?php if (!empty($p['precio_anterior'])): ?>
                <small>$<?= number_format((float) $p['precio_anterior'], 2) ?></small>
              <?php endif; ?>
            </div>
            <div class="tallas-card" aria-label="Tallas disponibles">
              <?php if (!$p['tallas']): ?>
                <span class="text-muted small">Sin tallas registradas</span>
              <?php else: ?>
                <?php foreach ($p['tallas'] as $t): ?>
                  <button type="button" class="talla <?= (int) $t['stock'] > 0 ? '' : 'agotada' ?>"
                          data-talla="<?= h($t['talla']) ?>" data-stock="<?= (int) $t['stock'] ?>"
                          title="Stock: <?= (int) $t['stock'] ?>"
                          aria-disabled="<?= (int) $t['stock'] < 1 ? 'true' : 'false' ?>">
                    <?= h($t['talla']) ?>
                  </button>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-2 mt-3">
              <label class="small text-muted mb-0" for="cantidad-<?= (int) $p['id'] ?>">Cantidad</label>
              <select id="cantidad-<?= (int) $p['id'] ?>" class="form-select form-select-sm select-cantidad"
                      aria-label="Cantidad de <?= h($p['nombre']) ?>"
                      <?= ($agotado || $esAdmin) ? 'disabled' : '' ?>>
                <?php if ($agotado): ?>
                  <option value="0">Agotado</option>
                <?php else: ?>
                  <?php for ($n = 1; $n <= $stockPrimerTalla; $n++): ?>
                    <option value="<?= $n ?>"><?= $n ?></option>
                  <?php endfor; ?>
                <?php endif; ?>
              </select>
            </div>
            <button type="button" class="btn btn-dark w-100 mt-2"
                    <?= $esAdmin ? 'data-solo-clientes="1" disabled' : ($agotado ? 'disabled' : 'data-agregar') ?>
                    data-id="<?= (int) $p['id'] ?>"
                    data-nombre="<?= h($p['nombre']) ?>"
                    data-precio="<?= (float) $p['precio'] ?>"><?= $esAdmin ? 'Solo clientes pueden comprar' : ($agotado ? 'Agotado' : 'Agregar al carrito') ?></button>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

</main>

<footer class="pie-sitio mt-5 py-4">
  <div class="container">
    <div class="row gy-3 align-items-center">
      <div class="col-md-6">
        <strong>Estilo <span>León</span></strong>
        <p class="mb-0 small">Ropa para todos los días. Hecha con detalle, pensada para ti.</p>
      </div>
      <div class="col-md-6 text-md-end small">
        <a href="<?= h(BASE) ?>?c=pagina&amp;a=nosotros">Nosotros</a> ·
        <a href="<?= h(BASE) ?>?c=producto&amp;a=listar">Catálogo</a> ·
        &copy; <?= date('Y') ?> Estilo León
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap y scripts propios: manejo del DOM y carrito en localStorage -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.BASE_URL = <?= json_encode(BASE, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= h(URL_PUBLICA . 'js/carrito.js') ?>"></script>
<script src="<?= h(URL_PUBLICA . 'js/carrusel.js') ?>"></script>
<script src="<?= h(URL_PUBLICA . 'js/tienda.js') ?>"></script>
</body>
</html>

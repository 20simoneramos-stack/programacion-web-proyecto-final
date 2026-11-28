<?php
/** Submenú del panel de administración (se incluye en cada vista admin). */
$seccion = $seccion ?? '';
$items = [
    ['admin', 'index', 'Resumen'],
    ['admin', 'productos', 'Productos'],
    ['admin', 'categorias', 'Categorías'],
    ['admin', 'pedidos', 'Pedidos'],
];
?>
<ul class="nav nav-pills mb-4 admin-nav">
  <?php foreach ($items as [$c, $a, $etiqueta]): ?>
    <li class="nav-item">
      <a class="nav-link <?= $seccion === $a ? 'active' : '' ?>"
         href="<?= h(BASE) ?>?c=<?= h($c) ?>&amp;a=<?= h($a) ?>"><?= h($etiqueta) ?></a>
    </li>
  <?php endforeach; ?>
</ul>

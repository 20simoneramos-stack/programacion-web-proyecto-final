<?php
/**
 * Layout común: menú responsivo con opciones según el rol.
 * visitante -> Entrar / Registrarse
 * cliente   -> Carrito / Mis pedidos / Salir
 * admin     -> Panel admin / Salir (no compra)
 */
$usuarioSesion = $_SESSION['usuario'] ?? null;
$rolSesion = $usuarioSesion['rol'] ?? 'invitado';
$flashActual = flash_tomar();
// Categorías desde la BD: cualquier alta desde el panel aparece sola en el menú.
$categoriasMenu = $categorias ?? (new Categoria())->todos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Estilo León: ropa casual de calidad. Playeras, hoodies y sudaderas.">
  <title><?= h($titulo ?? 'Estilo León') ?> | Estilo León</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= h(URL_PUBLICA . 'css/estilo.css') ?>" rel="stylesheet">
</head>
<body>
<a class="salto-contenido" href="#contenido">Saltar al contenido</a>

<nav class="navbar navbar-expand-lg navbar-dark navbar-estilo sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= h(BASE) ?>">Estilo <span>León</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuPrincipal">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= h(BASE) ?>">Inicio</a></li>
        <?php foreach ($categoriasMenu as $cat): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= h(BASE . '?c=producto&a=categoria&cat=' . rawurlencode($cat['nombre'])) ?>">
              <?= h($cat['nombre']) ?>
            </a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item"><a class="nav-link" href="<?= h(BASE) ?>?c=pagina&amp;a=nosotros">Nosotros</a></li>
      </ul>

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <?php if ($rolSesion === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= h(BASE) ?>?c=admin&amp;a=index">Panel admin</a></li>
        <?php elseif ($rolSesion === 'cliente'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= h(BASE) ?>?c=pedido&amp;a=mis">Mis pedidos</a></li>
        <?php endif; ?>

        <?php if ($rolSesion !== 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link posicion-carrito" href="<?= h(BASE) ?>?c=carrito&amp;a=ver">
              Carrito <span class="badge rounded-pill carrito-badge" id="carrito-contador">0</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if ($rolSesion !== 'invitado'): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="menuUsuario" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Hola, <?= h($usuarioSesion['nombre']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menuUsuario">
              <?php if ($rolSesion === 'cliente'): ?>
                <li><a class="dropdown-item" href="<?= h(BASE) ?>?c=pedido&amp;a=mis">Mis pedidos</a></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= h(BASE) ?>?c=auth&amp;a=logout">Salir</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= h(BASE) ?>?c=auth&amp;a=login">Entrar</a></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-lg-2" href="<?= h(BASE) ?>?c=auth&amp;a=registro">Registrarse</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php if ($flashActual): ?>
  <div class="container mt-3">
    <div class="alert alert-<?= h($flashActual['tipo']) ?> alert-dismissible fade show" role="alert">
      <?= h($flashActual['mensaje']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
  </div>
<?php endif; ?>

<main id="contenido" class="container my-4">

<?php $yo = \App\Core\Sesion::jugador();
$puntosNav = (int) ((new \App\Models\Jugador())->obtener($yo['id'])['puntos_totales'] ?? 0); ?>
<!doctype html>
<html lang="es">
<head><?php require BASE_PATH . '/app/Views/partials/head.php'; ?></head>
<body class="zona-jugador">
<nav class="navbar navbar-expand-lg nav-jugador sticky-top">
  <div class="container">
    <a class="marca" href="<?= url('jugar') ?>"><img src="<?= asset('assets/img/logo.svg') ?>" alt=""> <?= e(\App\Core\App::config('app.nombre')) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuJug" aria-label="Menú"><i class="bi bi-list"></i></button>
    <div class="collapse navbar-collapse" id="menuJug">
      <ul class="navbar-nav me-auto ms-lg-4">
        <li class="nav-item"><a class="nav-link<?= ruta_activa('jugar') === ' active' && !str_contains($_GET['r'] ?? '', 'ranking') ? ' active' : '' ?>" href="<?= url('jugar') ?>"><i class="bi bi-grid-1x2"></i> Panel</a></li>
        <li class="nav-item"><a class="nav-link<?= ruta_activa('jugar/ranking') ?>" href="<?= url('jugar/ranking') ?>"><i class="bi bi-bar-chart-steps"></i> Ranking</a></li>
        <li class="nav-item"><a class="nav-link<?= ruta_activa('perfil/premios') ?>" href="<?= url('perfil/premios') ?>"><i class="bi bi-award"></i> Premios</a></li>
        <li class="nav-item"><a class="nav-link<?= ruta_activa('perfil/calificar') ?>" href="<?= url('perfil/calificar') ?>"><i class="bi bi-star"></i> Califica</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <button class="btn-icono" id="btnSonido" type="button" title="Activar/desactivar sonido"><i class="bi bi-volume-up-fill"></i></button>
        <span class="pildora-puntos" title="Tus puntos"><i class="bi bi-gem"></i> <?= number_format($puntosNav) ?> pts</span>
        <div class="dropdown">
          <a href="#" class="usuario-chip" data-bs-toggle="dropdown">
            <img src="<?= asset($yo['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt="avatar">
            <span><?= e($yo['alias']) ?></span><i class="bi bi-chevron-down small"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= url('perfil') ?>"><i class="bi bi-person-circle"></i> Mi perfil y avatar</a></li>
            <li><a class="dropdown-item" href="<?= url('inicio') ?>"><i class="bi bi-house"></i> Página pública</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><form method="post" action="<?= url('jugador/salir') ?>"><?= csrf_campo() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button></form></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>
<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
<main class="container py-4"><?= $contenido ?></main>
<?php require BASE_PATH . '/app/Views/partials/scripts.php'; ?>
</body>
</html>

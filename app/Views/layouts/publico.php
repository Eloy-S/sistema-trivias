<!doctype html>
<html lang="es">
<head><?php require BASE_PATH . '/app/Views/partials/head.php'; ?></head>
<body class="publico">
<nav class="navbar navbar-expand-lg nav-publica sticky-top">
  <div class="container">
    <a class="marca" href="<?= url('inicio') ?>"><img src="<?= asset('assets/img/logo.svg') ?>" alt=""> <?= e(\App\Core\App::config('app.nombre')) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPub" aria-label="Menú"><i class="bi bi-list"></i></button>
    <div class="collapse navbar-collapse" id="menuPub">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= url('inicio') ?>#software">El software</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('inicio') ?>#importancia">¿Por qué trivias?</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('inicio') ?>#noticias">Noticias</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('inicio') ?>#contacto">Contacto</a></li>
        <?php if (\App\Core\Sesion::jugador()): ?>
          <li class="nav-item"><a class="btn btn-brillo" href="<?= url('jugar') ?>"><i class="bi bi-controller"></i> Ir a jugar</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('jugador/login') ?>">Entrar</a></li>
          <li class="nav-item"><a class="btn btn-brillo" href="<?= url('jugador/registro') ?>">Regístrate gratis</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
<main><?= $contenido ?></main>
<footer class="pie">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <div class="marca mb-2"><img src="<?= asset('assets/img/logo.svg') ?>" alt=""> <?= e(\App\Core\App::config('app.nombre')) ?></div>
        <p class="text-white-50 mb-0">Sistema de trivias para capacitación. Proyecto semestral de Desarrollo Web — Universidad Tecnológica de Panamá, Facultad de Ingeniería en Sistemas Computacionales.</p>
      </div>
      <div class="col-6 col-md-3">
        <h6>Explora</h6>
        <a href="<?= url('jugador/registro') ?>">Crear cuenta</a><a href="<?= url('jugador/login') ?>">Iniciar sesión</a><a href="<?= url('inicio') ?>#noticias">Noticias</a>
      </div>
      <div class="col-6 col-md-4">
        <h6>Contacto</h6>
        <span><i class="bi bi-envelope"></i> contacto@trivialab.edu.pa</span>
        <span><i class="bi bi-geo-alt"></i> Campus Víctor Levi Sasso, Panamá</span>
        <a href="<?= url('admin/login') ?>" class="mt-2"><i class="bi bi-shield-lock"></i> Acceso administrativo</a>
      </div>
    </div>
    <hr class="border-secondary">
    <small class="text-white-50">© <?= date('Y') ?> <?= e(\App\Core\App::config('app.nombre')) ?> · Grupo 1S3122</small>
  </div>
</footer>
<?php require BASE_PATH . '/app/Views/partials/scripts.php'; ?>
</body>
</html>

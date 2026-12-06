<?php $u = \App\Core\Sesion::usuario(); $esAdmin = $u['rol'] === 'admin';
$menu = [
    ['admin', 'speedometer2', 'Dashboard', true, true],
    ['Contenido', null, null, null, null],
    ['admin/temas', 'collection', 'Temas', true, false],
    ['admin/niveles', 'ladder', 'Niveles', true, false],
    ['admin/preguntas', 'patch-question', 'Preguntas', true, false],
    ['admin/premios', 'trophy', 'Premios', true, false],
    ['admin/avatares', 'person-bounding-box', 'Avatares', true, false],
    ['admin/qr', 'qr-code', 'Retos QR', true, false],
    ['admin/noticias', 'newspaper', 'Noticias', true, false],
    ['Seguimiento', null, null, null, null],
    ['admin/reportes', 'graph-up-arrow', 'Reportes', true, true],
    ['admin/jugadores', 'people', 'Jugadores', true, false],
    ['admin/reportes/calificaciones', 'star-half', 'Calificaciones', true, false],
    ['admin/contactos', 'envelope', 'Mensajes', true, false],
    ['Administración', null, null, $esAdmin, null],
    ['admin/usuarios', 'person-gear', 'Usuarios', $esAdmin, false],
    ['admin/errores', 'bug', 'Bitácora de errores', $esAdmin, false],
];
$rutaActual = $_GET['r'] ?? 'admin'; ?>
<!doctype html>
<html lang="es">
<head><?php require BASE_PATH . '/app/Views/partials/head.php'; ?></head>
<body class="zona-admin">
<aside class="sidebar" id="sidebar">
  <a class="marca" href="<?= url('admin') ?>"><img src="<?= asset('assets/img/logo.svg') ?>" alt=""> <?= e(\App\Core\App::config('app.nombre')) ?> <small>admin</small></a>
  <nav>
    <?php foreach ($menu as [$ruta, $icono, $texto, $visible, $exacta]):
        if ($visible === false) continue;
        if ($icono === null): if ($visible !== false): ?><div class="sidebar-titulo"><?= e($ruta) ?></div><?php endif; continue; endif;
        $activa = $exacta ? $rutaActual === $ruta : (str_starts_with($rutaActual, $ruta) && !($ruta === 'admin/reportes' && $rutaActual === 'admin/reportes/calificaciones')); ?>
      <a href="<?= url($ruta) ?>" class="<?= $activa ? 'active' : '' ?>"><i class="bi bi-<?= $icono ?>"></i> <?= e($texto) ?></a>
    <?php endforeach; ?>
  </nav>
  <a href="<?= url('inicio') ?>" target="_blank" class="sidebar-pie"><i class="bi bi-box-arrow-up-right"></i> Ver sitio público</a>
</aside>
<div class="admin-principal">
  <header class="admin-barra">
    <button class="btn-icono d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('abierta')"><i class="bi bi-list"></i></button>
    <h1 class="admin-titulo"><?= e($titulo ?? '') ?></h1>
    <div class="ms-auto d-flex align-items-center gap-3">
      <?php if (\App\Core\App::esDesarrollo()): ?><span class="badge-dev" title="Se muestran todos los errores"><i class="bi bi-cone-striped"></i> Modo desarrollo</span><?php endif; ?>
      <div class="dropdown">
        <a href="#" class="usuario-chip" data-bs-toggle="dropdown">
          <span class="inicial"><?= e(mb_substr($u['nombre'], 0, 1)) ?></span>
          <span class="d-none d-md-inline"><?= e($u['nombre']) ?> <small class="text-muted">· <?= e($u['rol']) ?></small></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><form method="post" action="<?= url('admin/salir') ?>"><?= csrf_campo() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button></form></li>
        </ul>
      </div>
    </div>
  </header>
  <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
  <main class="admin-contenido"><?= $contenido ?></main>
</div>
<?php require BASE_PATH . '/app/Views/partials/scripts.php'; ?>
</body>
</html>

<?php $iconos = ['aprobado' => 'check-circle-fill', 'disponible' => 'play-circle-fill', 'bloqueado' => 'lock-fill'];
$avanceGlobal = $progreso ? round(array_sum(array_column($progreso, 'avance')) / count($progreso)) : 0; ?>
<div class="banner-jugador mb-4">
  <div class="row align-items-center g-4">
    <div class="col-md-6 d-flex align-items-center gap-3">
      <img class="avatar-grande" src="<?= asset($jugador['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt="avatar">
      <div>
        <div class="opacity-75">¡Hola de nuevo!</div>
        <h2 class="mb-1">@<?= e($jugador['alias']) ?></h2>
        <a href="<?= url('perfil') ?>" class="btn btn-sm btn-light"><i class="bi bi-palette"></i> Cambiar avatar</a>
      </div>
    </div>
    <div class="col-md-6">
      <div class="row text-center g-2">
        <div class="col-4 dato"><b><?= number_format($jugador['puntos_totales']) ?></b><span>puntos</span></div>
        <div class="col-4 dato"><b><?= $posicion ? '#' . $posicion : '—' ?></b><span>de <?= $totalJugadores ?> jugadores</span></div>
        <div class="col-4 dato"><b><?= count($premios) ?></b><span>insignias</span></div>
      </div>
      <div class="mt-3">
        <div class="d-flex justify-content-between small mb-1"><span>Avance general</span><b><?= $avanceGlobal ?>%</b></div>
        <div class="barra-avance" style="background:rgba(255,255,255,.2)"><div style="width:0;--c:#FFC93C" data-valor="<?= $avanceGlobal ?>"></div></div>
      </div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
  <div><h3 class="mb-0">Elige un tema</h3><p class="text-muted mb-0">Los niveles se desbloquean conforme avanzas.</p></div>
</div>
<div class="row g-4 mb-4">
  <?php foreach ($progreso as $t): ?>
    <div class="col-md-6 col-lg-4">
      <div class="tema-card" style="--c: <?= e($t['color']) ?>">
        <div class="cabeza">
          <div class="ico"><i class="bi <?= e($t['icono']) ?>"></i></div>
          <div><h4 class="mb-0"><?= e($t['nombre']) ?></h4><small class="text-muted"><?= (int) $t['puntos'] ?> pts en este tema</small></div>
        </div>
        <div class="cuerpo">
          <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Avance del tema</span><b><?= $t['avance'] ?>%</b></div>
          <div class="barra-avance mb-3"><div style="width:0" data-valor="<?= $t['avance'] ?>"></div></div>
          <div class="niveles-mini mb-3">
            <?php foreach ($t['niveles'] as $n): ?>
              <span class="nivel-pill <?= $n['estado'] ?>" title="<?= $n['mejor'] !== null ? 'Mejor: ' . $n['mejor'] . '%' : '' ?>"><i class="bi bi-<?= $iconos[$n['estado']] ?>"></i> <?= e($n['nombre']) ?></span>
            <?php endforeach; ?>
          </div>
          <a href="<?= url('jugar/tema', ['id' => $t['id']]) ?>" class="btn btn-jugar mt-auto"><?= $t['avance'] >= 100 ? '<i class="bi bi-arrow-repeat"></i> Repasar' : '<i class="bi bi-play-fill"></i> Jugar' ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-clock-history text-violeta"></i> Mis últimas partidas</div>
      <?php foreach ($historial as $h): ?>
        <div class="historial-item">
          <span class="punto-tema" style="--c: <?= e($h['color']) ?>"></span>
          <div class="flex-grow-1"><b><?= e($h['tema']) ?></b> · <?= e($h['nivel']) ?><?= $h['qr_set_id'] ? ' <span class="badge text-bg-light"><i class="bi bi-qr-code"></i> QR</span>' : '' ?><div class="small text-muted"><?= fecha($h['fin']) ?> · <?= duracion((float) $h['duracion_seg']) ?></div></div>
          <span class="fw-bold"><?= (int) $h['correctas'] ?>/<?= (int) $h['total_preguntas'] ?></span>
          <span class="estado <?= $h['aprobada'] ? 'on' : 'off' ?>"><?= $h['aprobada'] ? 'Aprobada' : 'No aprobada' ?></span>
          <a href="<?= url('jugar/resultado', ['id' => $h['id']]) ?>" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
        </div>
      <?php endforeach; ?>
      <?php if (!$historial): ?><div class="vacio-estado"><i class="bi bi-controller"></i>Aún no has jugado. ¡Empieza con un tema!</div><?php endif; ?>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-award text-warning"></i> Mis insignias <a href="<?= url('perfil/premios') ?>" class="ms-auto small fw-semibold">Ver vitrina</a></div>
      <div class="d-flex flex-wrap gap-3">
        <?php foreach ($premios as $p): ?>
          <img src="<?= asset($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" title="<?= e($p['nombre']) ?>" style="width:72px">
        <?php endforeach; ?>
      </div>
      <?php if (!$premios): ?><div class="vacio-estado"><i class="bi bi-trophy"></i>Aprueba un nivel para ganar tu primera insignia.</div><?php endif; ?>
      <hr>
      <a href="<?= url('perfil/calificar') ?>" class="btn btn-outline-primary w-100"><i class="bi bi-star"></i> Califica la aplicación</a>
    </div>
  </div>
</div>

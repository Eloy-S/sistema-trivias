<?php $iconos = ['aprobado' => 'patch-check-fill', 'disponible' => 'play-fill', 'bloqueado' => 'lock-fill']; ?>
<a href="<?= url('jugar') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver al panel</a>
<div class="row g-4 mt-1">
  <div class="col-lg-7">
    <div class="tema-card mb-4" style="--c: <?= e($tema['color']) ?>; height:auto">
      <div class="cabeza">
        <div class="ico"><i class="bi <?= e($tema['icono']) ?>"></i></div>
        <div class="flex-grow-1"><h2 class="mb-0"><?= e($tema['nombre']) ?></h2><span class="text-muted"><?= e($tema['descripcion']) ?></span></div>
        <div class="text-end"><b class="fs-3"><?= $tema['avance'] ?>%</b><div class="small text-muted">completado</div></div>
      </div>
      <div class="cuerpo"><div class="barra-avance"><div style="width:0" data-valor="<?= $tema['avance'] ?>"></div></div></div>
    </div>

    <h4 class="mb-3">Niveles</h4>
    <?php $mostrados = 0; foreach ($tema['niveles'] as $n):
      // Los niveles se muestran conforme avanza: los bloqueados aparecen como "misterio" excepto el siguiente
      $oculto = $n['estado'] === 'bloqueado' && $mostrados++ > 0; ?>
      <div class="nivel-fila <?= $n['estado'] ?>">
        <div class="medalla"><i class="bi bi-<?= $iconos[$n['estado']] ?>"></i></div>
        <div class="flex-grow-1">
          <h5 class="mb-1"><?= $oculto ? 'Nivel ' . (int) $n['orden'] . ' · ???' : e($n['nombre']) ?></h5>
          <?php if ($oculto): ?>
            <div class="small text-muted">Sigue avanzando para descubrir este nivel.</div>
          <?php else: ?>
            <div class="small text-muted"><?= e($n['descripcion']) ?></div>
            <div class="small mt-1">
              <span class="me-3"><i class="bi bi-bullseye"></i> Aprueba con <?= (int) $n['puntaje_minimo'] ?>%</span>
              <span class="me-3"><i class="bi bi-question-circle"></i> <?= $n['preguntas'] ?> preguntas</span>
              <?php if ($n['intentos']): ?><span><i class="bi bi-graph-up"></i> Mejor: <b><?= $n['mejor'] ?>%</b> en <?= $n['intentos'] ?> intento(s)</span><?php endif; ?>
            </div>
            <?php if ($n['mejor'] !== null): ?>
              <div class="barra-avance mt-2" style="height:8px"><div style="width:0;--c:<?= e($tema['color']) ?>" data-valor="<?= $n['mejor'] ?>"></div></div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
        <?php if ($n['estado'] !== 'bloqueado'): ?>
          <form method="post" action="<?= url('jugar/iniciar') ?>">
            <?= csrf_campo() ?>
            <input type="hidden" name="tema_id" value="<?= $tema['id'] ?>"><input type="hidden" name="nivel_id" value="<?= $n['id'] ?>">
            <button class="btn text-nowrap <?= $n['estado'] === 'aprobado' ? 'btn-outline-primary' : 'btn-jugar' ?>" <?= $n['preguntas'] ? '' : 'disabled' ?>>
              <?= $n['estado'] === 'aprobado' ? '<i class="bi bi-arrow-repeat"></i> Repetir' : '<i class="bi bi-play-fill"></i> Jugar' ?>
            </button>
          </form>
        <?php else: ?>
          <span class="text-muted small text-end"><i class="bi bi-lock"></i><br>Aprueba el nivel anterior</span>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <a href="<?= url('perfil/calificar', ['tema' => $tema['id']]) ?>" class="btn btn-light mt-2"><i class="bi bi-star-half"></i> ¿Qué te parece este tema? Califícalo</a>
  </div>

  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-people text-violeta"></i> Jugadores en <?= e($tema['nombre']) ?></div>
      <?php foreach ($ranking as $i => $r): ?>
        <div class="ranking-fila <?= (int) $r['id'] === $yo ? 'yo' : '' ?>">
          <span class="pos p<?= $i + 1 ?>"><?= $i + 1 ?></span>
          <img src="<?= asset($r['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt="">
          <div class="flex-grow-1">
            <b>@<?= e($r['alias']) ?></b><?= (int) $r['id'] === $yo ? ' <span class="badge bg-primary">Tú</span>' : '' ?>
            <div class="barra-avance mt-1" style="height:6px"><div style="width:0;--c:<?= e($tema['color']) ?>" data-valor="<?= round($r['niveles_aprobados'] / max(1, count($tema['niveles'])) * 100) ?>"></div></div>
          </div>
          <span class="fw-bold small"><?= (int) $r['puntos'] ?> pts</span>
        </div>
      <?php endforeach; ?>
      <?php if (!$ranking): ?><div class="vacio-estado"><i class="bi bi-flag"></i>¡Sé el primero en jugar este tema!</div><?php endif; ?>
    </div>
  </div>
</div>

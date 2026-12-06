<div class="row g-4 justify-content-center">
  <div class="col-lg-7">
    <div class="resultado-escena <?= $escena['clase'] ?>">
      <img class="escena" src="<?= asset('assets/img/' . $escena['img']) ?>" alt="Resultado <?= (int) $partida['correctas'] ?> de <?= (int) $partida['total_preguntas'] ?>">
      <div class="marcador mt-2"><?= (int) $partida['correctas'] ?>/<?= (int) $partida['total_preguntas'] ?></div>
      <h2 class="mt-2"><?= e($escena['titulo']) ?></h2>
      <p class="mb-0 opacity-75"><?= e($partida['tema']) ?> · <?= e($partida['nivel']) ?> · <?= (float) $partida['porcentaje'] ?>% de aciertos · <?= duracion((float) $partida['duracion_seg']) ?></p>
      <div class="mt-3"><span class="pildora-puntos fs-5"><i class="bi bi-gem"></i> +<?= (int) $partida['puntaje'] ?> pts</span></div>
    </div>

    <?php if ($premio): ?>
      <div class="premio-ganado mt-4">
        <img src="<?= asset($premio['imagen']) ?>" alt="">
        <div><div class="text-warning fw-bold small text-uppercase">¡Nueva insignia desbloqueada!</div><h4 class="mb-1"><?= e($premio['nombre']) ?></h4><div class="text-muted"><?= e($premio['descripcion']) ?> <b class="text-dark">+<?= (int) $premio['puntos_bonus'] ?> pts de bonificación</b></div></div>
      </div>
    <?php endif; ?>

    <div class="tarjeta tarjeta-cuerpo mt-4">
      <?php if ($partida['aprobada']): ?>
        <div class="alert alert-success border-0 d-flex gap-2 align-items-center"><i class="bi bi-unlock-fill fs-4"></i>
          <div><b>¡Nivel aprobado!</b> <?= $siguiente ? 'Desbloqueaste el nivel <b>' . e($siguiente['nombre']) . '</b>.' : 'Completaste todos los niveles de este tema. ¡Eres Experto!' ?></div></div>
      <?php else: ?>
        <div class="alert alert-warning border-0 d-flex gap-2 align-items-center"><i class="bi bi-arrow-repeat fs-4"></i>
          <div>Necesitas <b><?= (int) $partida['puntaje_minimo'] ?>%</b> para aprobar <?= e($partida['nivel']) ?>. ¡Vuelve a intentarlo!</div></div>
      <?php endif; ?>
      <div class="d-flex flex-wrap gap-2">
        <form method="post" action="<?= url('jugar/iniciar') ?>"><?= csrf_campo() ?>
          <input type="hidden" name="tema_id" value="<?= (int) $partida['tema_id'] ?>"><input type="hidden" name="nivel_id" value="<?= (int) ($siguiente['id'] ?? $partida['nivel_id']) ?>">
          <button class="btn btn-jugar"><i class="bi bi-play-fill"></i> <?= $siguiente ? 'Jugar ' . e($siguiente['nombre']) : 'Jugar otra vez' ?></button></form>
        <a href="<?= url('jugar/tema', ['id' => $partida['tema_id']]) ?>" class="btn btn-outline-primary">Ver niveles</a>
        <a href="<?= url('jugar/ranking') ?>" class="btn btn-light"><i class="bi bi-bar-chart-steps"></i> Ranking</a>
        <a href="<?= url('perfil/calificar', ['tema' => $partida['tema_id']]) ?>" class="btn btn-light"><i class="bi bi-star"></i> Calificar tema</a>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-list-check text-violeta"></i> Repaso de tus respuestas</div>
      <?php foreach ($respuestas as $i => $r): ?>
        <div class="historial-item align-items-start">
          <i class="bi <?= $r['es_correcta'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' ?> fs-5"></i>
          <div class="flex-grow-1">
            <div class="fw-semibold"><?= $i + 1 ?>. <?= e($r['enunciado']) ?></div>
            <div class="small">Tu respuesta: <?= $r['elegida'] !== null ? e($r['elegida']) : '<i>sin responder</i>' ?>
              <?php if (!$r['es_correcta']): ?><br><span class="text-success">Correcta: <?= e($r['correcta']) ?></span><?php endif; ?></div>
          </div>
          <span class="small text-muted text-nowrap"><i class="bi bi-stopwatch"></i> <?= number_format($r['tiempo_ms'] / 1000, 1) ?> s</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<script src="<?= asset('assets/vendor/confetti/confetti.browser.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  Sonidos.reproducir(<?= json_encode($escena['sonido']) ?>);
  <?php if ($premio): ?>Sonidos.reproducir('premio');<?php endif; ?>
  <?php if ((int) $partida['correctas'] / max(1, (int) $partida['total_preguntas']) >= 0.6): ?>
  if (window.confetti) {
    const fin = Date.now() + 1800;
    (function lanzar() {
      confetti({ particleCount: 5, angle: 60, spread: 60, origin: { x: 0 } });
      confetti({ particleCount: 5, angle: 120, spread: 60, origin: { x: 1 } });
      if (Date.now() < fin) requestAnimationFrame(lanzar);
    })();
  }
  <?php endif; ?>
});
</script>

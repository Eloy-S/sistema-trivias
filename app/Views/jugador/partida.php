<div class="juego" id="juego"
     data-partida="<?= (int) $partida['id'] ?>"
     data-url-preguntas="<?= e(url('jugar/api/preguntas', ['id' => $partida['id']])) ?>"
     data-url-responder="<?= e(url('jugar/api/responder')) ?>"
     data-url-finalizar="<?= e(url('jugar/api/finalizar')) ?>">
  <div class="juego-cabecera">
    <div>
      <span class="etiqueta-tema" style="--c: <?= e($partida['color']) ?>"><i class="bi <?= e($partida['icono']) ?>"></i> <?= e($partida['tema']) ?></span>
      <span class="nivel-pill disponible ms-1"><?= e($partida['nivel']) ?></span>
      <?php if ($partida['qr_set_id']): ?><span class="nivel-pill aprobado ms-1"><i class="bi bi-qr-code"></i> Reto QR</span><?php endif; ?>
      <div class="small text-muted mt-1">Pregunta <b id="contador">1 / ?</b> · <i class="bi bi-gem"></i> <b id="puntos">0</b> pts · Aprueba con <?= (int) $partida['puntaje_minimo'] ?>%</div>
    </div>
    <div class="reloj ms-auto" id="reloj">
      <svg width="74" height="74" viewBox="0 0 74 74"><circle class="fondo-reloj" cx="37" cy="37" r="32" stroke-width="7" fill="none"/><circle id="arco" class="arco" cx="37" cy="37" r="32" stroke-width="7" fill="none" stroke-linecap="round"/></svg>
      <div class="numero" id="segundos">—</div>
    </div>
  </div>
  <div class="progreso-preguntas mb-4" id="progreso"></div>
  <div id="tarjeta" class="tarjeta-pregunta">
    <div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-3 fw-semibold">Preparando tus preguntas…</p></div>
  </div>
</div>
<script src="<?= asset('assets/js/juego.js') ?>?v=1" defer></script>

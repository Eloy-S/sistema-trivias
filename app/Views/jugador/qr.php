<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="tarjeta tarjeta-cuerpo text-center p-5">
      <div class="mx-auto mb-3 d-grid" style="width:84px;height:84px;border-radius:24px;place-items:center;background:<?= e($set['color']) ?>;color:#fff;font-size:2.4rem"><i class="bi bi-qr-code-scan"></i></div>
      <div class="text-muted small text-uppercase fw-bold">Reto por código QR</div>
      <h2 class="mt-1"><?= e($set['nombre']) ?></h2>
      <p class="text-muted"><span class="etiqueta-tema" style="--c: <?= e($set['color']) ?>"><i class="bi <?= e($set['icono']) ?>"></i> <?= e($set['tema']) ?></span> · Nivel <?= e($set['nivel']) ?> · <?= $numPreguntas ?> preguntas</p>
      <?php if ($desbloqueado): ?>
        <form method="post" action="<?= url('qr/iniciar') ?>"><?= csrf_campo() ?>
          <input type="hidden" name="codigo" value="<?= e($set['codigo']) ?>">
          <button class="btn btn-jugar btn-lg px-5"><i class="bi bi-play-fill"></i> ¡Comenzar reto!</button>
        </form>
      <?php else: ?>
        <div class="alert alert-warning border-0"><i class="bi bi-lock-fill"></i> Este reto es de nivel <b><?= e($set['nivel']) ?></b>. Primero aprueba el nivel <b><?= e($anterior['nombre'] ?? '') ?></b> de <?= e($set['tema']) ?>.</div>
        <a href="<?= url('jugar/tema', ['id' => $set['tema_id']]) ?>" class="btn btn-jugar">Ir al tema</a>
      <?php endif; ?>
    </div>
  </div>
</div>

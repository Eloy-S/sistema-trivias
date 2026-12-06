<?php $ganados = count(array_filter($premios, fn ($p) => $p['obtenido_en'])); ?>
<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
  <div><h2 class="mb-1">Vitrina de premios</h2><p class="text-muted mb-0">Gana una insignia cada vez que apruebas un nivel. ¡Colecciónalas todas!</p></div>
  <div class="text-end"><b class="fs-3"><?= $ganados ?>/<?= count($premios) ?></b><div class="small text-muted">insignias</div></div>
</div>
<div class="barra-avance mb-4"><div style="width:0" data-valor="<?= count($premios) ? round($ganados / count($premios) * 100) : 0 ?>"></div></div>
<div class="row g-4">
  <?php $temaActual = null; foreach ($premios as $p): if ($temaActual !== $p['tema']): $temaActual = $p['tema']; ?>
    <div class="col-12"><h5 class="mb-0 mt-2"><span class="etiqueta-tema" style="--c: <?= e($p['color']) ?>"><?= e($p['tema']) ?></span></h5></div>
  <?php endif; ?>
    <div class="col-6 col-md-4">
      <div class="premio-card <?= $p['obtenido_en'] ? '' : 'bloqueado' ?>">
        <img src="<?= asset($p['imagen']) ?>" alt="">
        <h6 class="mt-2 mb-1 fw-bold"><?= e($p['nombre']) ?></h6>
        <div class="small text-muted"><?= e($p['nivel']) ?> · +<?= (int) $p['puntos_bonus'] ?> pts</div>
        <div class="small mt-2"><?= $p['obtenido_en'] ? '<span class="estado on"><i class="bi bi-check2"></i> ' . fecha($p['obtenido_en'], 'd/m/Y') . '</span>' : '<span class="estado off"><i class="bi bi-lock"></i> Bloqueada</span>' ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

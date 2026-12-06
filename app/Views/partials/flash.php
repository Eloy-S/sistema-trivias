<?php if (!empty($flash)): ?>
<div class="toast-zona">
  <?php foreach ($flash as $f):
      $icono = ['success' => 'check-circle-fill', 'danger' => 'x-octagon-fill', 'warning' => 'exclamation-triangle-fill', 'info' => 'info-circle-fill'][$f['tipo']] ?? 'info-circle-fill'; ?>
    <div class="alerta alerta-<?= e($f['tipo']) ?>" role="alert">
      <i class="bi bi-<?= $icono ?>"></i>
      <span><?= e($f['mensaje']) ?></span>
      <button type="button" class="alerta-cerrar" aria-label="Cerrar" onclick="this.parentElement.remove()">&times;</button>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

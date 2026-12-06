<div class="barra-herramientas">
  <p class="text-muted mb-0">Todo error del sistema se registra en <code>storage/logs/errores.log</code>. En modo desarrollo además se muestra en pantalla con su detalle.</p>
  <div class="d-flex gap-2 flex-wrap">
    <div class="dropdown">
      <button class="btn btn-warning dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-bug"></i> Provocar error de prueba</button>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="<?= url('admin/errores/probar', ['tipo' => 'warning']) ?>">Warning (índice inexistente)</a></li>
        <li><a class="dropdown-item" href="<?= url('admin/errores/probar', ['tipo' => 'excepcion']) ?>">Excepción no capturada</a></li>
        <li><a class="dropdown-item" href="<?= url('admin/errores/probar', ['tipo' => 'sql']) ?>">Error de SQL (PDOException)</a></li>
        <li><a class="dropdown-item" href="<?= url('admin/errores/probar', ['tipo' => 'division']) ?>">División entre cero</a></li>
      </ul>
    </div>
    <form method="post" action="<?= url('admin/errores/limpiar') ?>" data-confirmar="¿Vaciar la bitácora?"><?= csrf_campo() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Vaciar</button></form>
  </div>
</div>
<div class="tarjeta">
  <?php foreach ($lineas as $l): ?><div class="log-linea"><?= e($l) ?></div><?php endforeach; ?>
  <?php if (!$lineas): ?><div class="vacio-estado"><i class="bi bi-emoji-sunglasses"></i>Sin errores registrados.</div><?php endif; ?>
</div>

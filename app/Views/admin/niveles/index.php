<div class="barra-herramientas">
  <p class="text-muted mb-0">El orden define la progresión: no se puede jugar un nivel sin aprobar el anterior.</p>
  <?php if (\App\Core\Sesion::usuario()['rol'] === 'admin'): ?><a href="<?= url('admin/niveles/crear') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo nivel</a><?php endif; ?>
</div>
<div class="row g-3">
  <?php foreach ($niveles as $n): ?>
    <div class="col-md-4">
      <div class="tarjeta tarjeta-cuerpo h-100">
        <div class="d-flex align-items-center gap-3 mb-2"><span class="kpi p-0"><span class="ico g-violeta"><?= (int) $n['orden'] ?></span></span><h4 class="mb-0"><?= e($n['nombre']) ?></h4></div>
        <p class="text-muted small"><?= e($n['descripcion']) ?></p>
        <div class="mb-3"><i class="bi bi-bullseye text-violeta"></i> Aprueba con <b><?= (int) $n['puntaje_minimo'] ?>%</b> de aciertos</div>
        <?php if (\App\Core\Sesion::usuario()['rol'] === 'admin'): ?>
        <div class="acciones justify-content-start">
          <a href="<?= url('admin/niveles/editar', ['id' => $n['id']]) ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i> Editar</a>
          <form method="post" action="<?= url('admin/niveles/eliminar') ?>" data-confirmar="¿Eliminar este nivel?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $n['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

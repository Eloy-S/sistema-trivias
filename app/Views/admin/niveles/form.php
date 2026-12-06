<?php $edit = $n !== null; ?>
<a href="<?= url('admin/niveles') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/niveles/actualizar' : 'admin/niveles/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:640px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $n['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nombre</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $n['nombre'] ?? '') ?>"><?= error_campo('nombre') ?></div>
    <div class="col-md-3"><label class="form-label">Orden</label><input type="number" min="1" name="orden" class="form-control<?= clase_error('orden') ?>" value="<?= viejo('orden', $n['orden'] ?? '') ?>"><?= error_campo('orden') ?></div>
    <div class="col-md-3"><label class="form-label">% para aprobar</label><input type="number" min="1" max="100" name="puntaje_minimo" class="form-control<?= clase_error('puntaje_minimo') ?>" value="<?= viejo('puntaje_minimo', $n['puntaje_minimo'] ?? 60) ?>"><?= error_campo('puntaje_minimo') ?></div>
    <div class="col-12"><label class="form-label">Descripción</label><input name="descripcion" class="form-control" value="<?= viejo('descripcion', $n['descripcion'] ?? '') ?>"></div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button></div>
  </div>
</form>

<?php $edit = $t !== null; $color = \App\Core\Sesion::viejo('color', $t['color'] ?? '#5B3CC4'); ?>
<a href="<?= url('admin/temas') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/temas/actualizar' : 'admin/temas/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:720px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $t['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Nombre del tema</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $t['nombre'] ?? '') ?>" placeholder="ej. PHP"><?= error_campo('nombre') ?></div>
    <div class="col-md-4"><label class="form-label">Color</label><input type="color" name="color" class="form-control form-control-color w-100<?= clase_error('color') ?>" value="<?= e($color) ?>"><?= error_campo('color') ?></div>
    <div class="col-12"><label class="form-label">Descripción</label><input name="descripcion" class="form-control<?= clase_error('descripcion') ?>" value="<?= viejo('descripcion', $t['descripcion'] ?? '') ?>"><?= error_campo('descripcion') ?></div>
    <div class="col-md-8"><label class="form-label">Ícono (Bootstrap Icons)</label><input name="icono" class="form-control" value="<?= viejo('icono', $t['icono'] ?? 'bi-lightbulb') ?>"><div class="form-text">Ej.: bi-filetype-php, bi-filetype-js, bi-box-seam, bi-database. Ver <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></div></div>
    <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= ($t['activo'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Visible para jugadores</label></div></div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button></div>
  </div>
</form>

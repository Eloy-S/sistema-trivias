<?php $edit = $a !== null; ?>
<a href="<?= url('admin/avatares') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" enctype="multipart/form-data" action="<?= url($edit ? 'admin/avatares/actualizar' : 'admin/avatares/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:640px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><?php endif; ?>
  <div class="text-center mb-3"><img id="prev" src="<?= $edit ? asset($a['imagen']) : '' ?>" class="<?= $edit ? '' : 'd-none' ?>" style="width:130px;border-radius:30px;background:var(--lila)" alt=""></div>
  <div class="mb-3"><label class="form-label">Nombre</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $a['nombre'] ?? '') ?>"><?= error_campo('nombre') ?></div>
  <div class="mb-3"><label class="form-label">Imagen <?= $edit ? '(opcional para reemplazarla)' : '' ?></label><input type="file" name="imagen" accept="image/*" data-preview="#prev" class="form-control<?= clase_error('imagen') ?>"><?= error_campo('imagen') ?></div>
  <div class="form-check form-switch mb-3"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= ($a['activo'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Activo (disponible para elegir)</label></div>
  <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
</form>

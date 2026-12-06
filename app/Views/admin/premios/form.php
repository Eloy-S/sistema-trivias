<?php $edit = $p !== null; $ts = (int) \App\Core\Sesion::viejo('tema_id', $p['tema_id'] ?? 0); $ns = (int) \App\Core\Sesion::viejo('nivel_id', $p['nivel_id'] ?? 0); ?>
<a href="<?= url('admin/premios') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" enctype="multipart/form-data" action="<?= url($edit ? 'admin/premios/actualizar' : 'admin/premios/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:820px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-8">
      <div class="row g-3">
        <div class="col-12"><label class="form-label">Nombre del premio</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $p['nombre'] ?? '') ?>"><?= error_campo('nombre') ?></div>
        <div class="col-md-6"><label class="form-label">Tema</label><select name="tema_id" class="form-select<?= clase_error('tema_id') ?>"><option value="">Selecciona…</option><?php foreach ($temas as $t): ?><option value="<?= $t['id'] ?>" <?= $ts === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('tema_id') ?></div>
        <div class="col-md-6"><label class="form-label">Nivel que se debe superar</label><select name="nivel_id" class="form-select<?= clase_error('nivel_id') ?>"><option value="">Selecciona…</option><?php foreach ($niveles as $n): ?><option value="<?= $n['id'] ?>" <?= $ns === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('nivel_id') ?></div>
        <div class="col-12"><label class="form-label">Descripción</label><input name="descripcion" class="form-control" value="<?= viejo('descripcion', $p['descripcion'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Puntos de bonificación</label><input type="number" min="0" name="puntos_bonus" class="form-control<?= clase_error('puntos_bonus') ?>" value="<?= viejo('puntos_bonus', $p['puntos_bonus'] ?? 50) ?>"><?= error_campo('puntos_bonus') ?></div>
        <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= ($p['activo'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Activo</label></div></div>
      </div>
    </div>
    <div class="col-md-4 text-center">
      <label class="form-label d-block">Imagen del premio</label>
      <img id="prev" src="<?= $edit ? asset($p['imagen']) : '' ?>" class="<?= $edit ? '' : 'd-none' ?> mb-2" style="width:140px" alt="">
      <input type="file" name="imagen" accept="image/*" data-preview="#prev" class="form-control<?= clase_error('imagen') ?>"><?= error_campo('imagen') ?>
      <div class="form-text">PNG, GIF animado, WEBP o SVG · máx. 2 MB</div>
    </div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar premio</button></div>
  </div>
</form>

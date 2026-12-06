<?php $edit = $u !== null; ?>
<a href="<?= url('admin/usuarios') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/usuarios/actualizar' : 'admin/usuarios/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:760px" novalidate>
  <?= csrf_campo() ?>
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Cédula</label>
      <?php if ($edit): ?>
        <input class="form-control campo-bloqueado" value="<?= e($u['cedula']) ?>" readonly disabled>
        <div class="form-text"><i class="bi bi-lock"></i> La cédula no se puede editar.</div>
      <?php else: ?>
        <input name="cedula" class="form-control<?= clase_error('cedula') ?>" value="<?= viejo('cedula') ?>" placeholder="8-888-1234"><?= error_campo('cedula') ?>
      <?php endif; ?>
    </div>
    <div class="col-md-6"><label class="form-label">Rol</label>
      <?php $rol = \App\Core\Sesion::viejo('rol', $u['rol'] ?? 'operativo'); ?>
      <select name="rol" class="form-select<?= clase_error('rol') ?>">
        <option value="operativo" <?= $rol === 'operativo' ? 'selected' : '' ?>>Operativo (temas, preguntas, premios)</option>
        <option value="admin" <?= $rol === 'admin' ? 'selected' : '' ?>>Administrativo (todo + usuarios)</option>
      </select><?= error_campo('rol') ?></div>
    <div class="col-md-6"><label class="form-label">Nombre completo</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $u['nombre'] ?? '') ?>"><?= error_campo('nombre') ?></div>
    <div class="col-md-6"><label class="form-label">Correo</label><input type="email" name="correo" class="form-control<?= clase_error('correo') ?>" value="<?= viejo('correo', $u['correo'] ?? '') ?>"><?= error_campo('correo') ?></div>
    <div class="col-md-6"><label class="form-label">Contraseña <?= $edit ? '<span class="text-muted fw-normal">(déjala vacía para no cambiarla)</span>' : '' ?></label><input type="password" name="password" class="form-control<?= clase_error('password') ?>" autocomplete="new-password"><?= error_campo('password') ?></div>
    <div class="col-md-6"><label class="form-label">Confirmar contraseña</label><input type="password" name="password_confirmacion" class="form-control<?= clase_error('password_confirmacion') ?>"><?= error_campo('password_confirmacion') ?></div>
    <?php if ($edit): ?>
      <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= $u['activo'] ? 'checked' : '' ?>><label class="form-check-label" for="act">Usuario activo</label></div></div>
    <?php endif; ?>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> <?= $edit ? 'Guardar cambios' : 'Registrar usuario' ?></button></div>
  </div>
</form>

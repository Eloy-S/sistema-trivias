<a href="<?= url('admin/usuarios') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<div class="tarjeta tarjeta-cuerpo mt-3" style="max-width:640px">
  <div class="d-flex align-items-center gap-3 mb-4">
    <span class="usuario-chip"><span class="inicial" style="width:64px;height:64px;font-size:1.6rem"><?= e(mb_substr($u['nombre'], 0, 1)) ?></span></span>
    <div><h3 class="mb-0"><?= e($u['nombre']) ?></h3><span class="estado <?= $u['activo'] ? 'on' : 'off' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></div>
  </div>
  <dl class="row mb-0">
    <dt class="col-sm-4">Cédula</dt><dd class="col-sm-8 mono"><?= e($u['cedula']) ?></dd>
    <dt class="col-sm-4">Correo</dt><dd class="col-sm-8"><?= e($u['correo']) ?></dd>
    <dt class="col-sm-4">Rol</dt><dd class="col-sm-8"><?= $u['rol'] === 'admin' ? 'Administrativo' : 'Operativo' ?></dd>
    <dt class="col-sm-4">Registrado</dt><dd class="col-sm-8"><?= fecha($u['creado_en']) ?></dd>
    <dt class="col-sm-4">Último acceso</dt><dd class="col-sm-8"><?= fecha($u['ultimo_acceso']) ?></dd>
    <dt class="col-sm-4">Actualizado</dt><dd class="col-sm-8"><?= fecha($u['actualizado_en']) ?></dd>
  </dl>
  <a href="<?= url('admin/usuarios/editar', ['id' => $u['id']]) ?>" class="btn btn-primary mt-3"><i class="bi bi-pencil"></i> Modificar</a>
</div>

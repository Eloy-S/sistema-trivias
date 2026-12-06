<div class="barra-herramientas">
  <p class="text-muted mb-0">Usuarios administrativos (gestionan usuarios) y operativos (alimentan temas y preguntas).</p>
  <a href="<?= url('admin/usuarios/crear') ?>" class="btn btn-primary"><i class="bi bi-person-plus"></i> Registrar usuario</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100" data-orden="1">
    <thead><tr><th>Cédula</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Último acceso</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td class="mono"><?= e($u['cedula']) ?></td>
          <td class="fw-semibold"><?= e($u['nombre']) ?></td>
          <td><?= e($u['correo']) ?></td>
          <td><span class="badge <?= $u['rol'] === 'admin' ? 'text-bg-dark' : 'bg-lila text-violeta' ?>"><?= $u['rol'] === 'admin' ? 'Administrativo' : 'Operativo' ?></span></td>
          <td><span class="estado <?= $u['activo'] ? 'on' : 'off' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
          <td data-order="<?= e($u['ultimo_acceso']) ?>"><?= fecha($u['ultimo_acceso']) ?></td>
          <td><div class="acciones">
            <a href="<?= url('admin/usuarios/ver', ['id' => $u['id']]) ?>" class="btn btn-sm btn-light" title="Consultar"><i class="bi bi-eye"></i></a>
            <a href="<?= url('admin/usuarios/editar', ['id' => $u['id']]) ?>" class="btn btn-sm btn-light" title="Modificar"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/usuarios/estado') ?>" data-confirmar="¿Cambiar el estado de este usuario?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button class="btn btn-sm <?= $u['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="<?= $u['activo'] ? 'Desactivar' : 'Activar' ?>"><i class="bi bi-power"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

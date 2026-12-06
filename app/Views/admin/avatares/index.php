<div class="barra-herramientas">
  <p class="text-muted mb-0">Desactivar un avatar impide usarlo, pero <b>no lo borra</b> de la base de datos.</p>
  <a href="<?= url('admin/avatares/crear') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo avatar</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100">
    <thead><tr><th class="no-ordenar">Imagen</th><th>Nombre</th><th>Origen</th><th>En uso</th><th>Estado</th><th>Creado</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($avatares as $a): ?>
        <tr>
          <td><img src="<?= asset($a['imagen']) ?>" class="miniatura" alt=""></td>
          <td class="fw-semibold"><?= e($a['nombre']) ?></td>
          <td><?= $a['dueno'] ? 'Subido por @' . e($a['dueno']) : '<span class="badge bg-lila text-violeta">Catálogo</span>' ?></td>
          <td><?= (int) $a['en_uso'] ?> jugador(es)</td>
          <td><span class="estado <?= $a['activo'] ? 'on' : 'off' ?>"><?= $a['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
          <td><?= fecha($a['creado_en'], 'd/m/Y') ?></td>
          <td><div class="acciones">
            <a href="<?= url('admin/avatares/editar', ['id' => $a['id']]) ?>" class="btn btn-sm btn-light" title="Modificar"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/avatares/estado') ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
              <button class="btn btn-sm <?= $a['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="<?= $a['activo'] ? 'Desactivar' : 'Activar' ?>"><i class="bi bi-<?= $a['activo'] ? 'eye-slash' : 'eye' ?>"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

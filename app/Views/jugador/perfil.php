<h2 class="mb-4">Mi perfil y avatar</h2>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="tarjeta tarjeta-cuerpo text-center">
      <img src="<?= asset($jugador['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt="" style="width:150px;border-radius:36px;background:var(--lila)">
      <h3 class="mt-3 mb-0">@<?= e($jugador['alias']) ?></h3>
      <div class="text-muted"><?= e($jugador['nombre']) ?></div>
      <div class="text-muted small"><?= e($jugador['correo']) ?></div>
      <div class="mt-3"><span class="pildora-puntos"><i class="bi bi-gem"></i> <?= number_format($jugador['puntos_totales']) ?> pts</span></div>
      <div class="small text-muted mt-3">Jugador desde <?= fecha($jugador['creado_en'], 'd/m/Y') ?></div>
    </div>

    <form method="post" action="<?= url('perfil/avatar/subir') ?>" enctype="multipart/form-data" class="tarjeta tarjeta-cuerpo mt-4" novalidate>
      <?= csrf_campo() ?>
      <div class="tarjeta-titulo"><i class="bi bi-<?= $editar ? 'pencil' : 'upload' ?> text-violeta"></i> <?= $editar ? 'Modificar mi avatar' : 'Crear mi propio avatar' ?></div>
      <?php if ($editar): ?><input type="hidden" name="avatar_id" value="<?= (int) $editar['id'] ?>"><?php endif; ?>
      <div class="text-center mb-3"><img id="prevAvatar" src="<?= $editar ? asset($editar['imagen']) : '' ?>" class="<?= $editar ? '' : 'd-none' ?>" style="width:110px;border-radius:26px;background:var(--lila)" alt=""></div>
      <div class="mb-3"><label class="form-label">Nombre del avatar</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $editar['nombre'] ?? '') ?>" placeholder="ej. Mi foto"><?= error_campo('nombre') ?></div>
      <div class="mb-3"><label class="form-label">Imagen <?= $editar ? '(opcional)' : '' ?></label><input type="file" name="imagen" accept="image/*" data-preview="#prevAvatar" class="form-control<?= clase_error('imagen') ?>"><?= error_campo('imagen') ?><div class="form-text">JPG, PNG, GIF, WEBP o SVG · máx. 1 MB</div></div>
      <button class="btn btn-primary w-100"><?= $editar ? 'Guardar cambios' : 'Subir y usar' ?></button>
      <?php if ($editar): ?><a href="<?= url('perfil') ?>" class="btn btn-link w-100">Cancelar</a><?php endif; ?>
    </form>
  </div>

  <div class="col-lg-8">
    <div class="tarjeta tarjeta-cuerpo mb-4">
      <div class="tarjeta-titulo"><i class="bi bi-palette text-violeta"></i> Elige tu avatar</div>
      <div class="selector-avatar" style="grid-template-columns: repeat(auto-fill, minmax(90px, 1fr))">
        <?php foreach ($catalogo as $a): ?>
          <form method="post" action="<?= url('perfil/avatar') ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
            <button class="border-0 bg-transparent p-1 w-100" title="<?= e($a['nombre']) ?>">
              <img src="<?= asset($a['imagen']) ?>" alt="" class="w-100" style="border-radius:18px;background:var(--lila);<?= (int) $jugador['avatar_id'] === (int) $a['id'] ? 'outline:3px solid var(--violeta);outline-offset:2px' : '' ?>">
              <small class="d-block text-truncate"><?= e($a['nombre']) ?></small>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-images text-violeta"></i> Mis avatares personalizados</div>
      <?php if ($propios): ?>
      <table class="table align-middle mb-0">
        <thead><tr class="small text-muted"><th>Imagen</th><th>Nombre</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          <?php foreach ($propios as $a): ?>
            <tr>
              <td><img src="<?= asset($a['imagen']) ?>" class="miniatura" alt=""></td>
              <td><?= e($a['nombre']) ?></td>
              <td><span class="estado <?= $a['activo'] ? 'on' : 'off' ?>"><?= $a['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
              <td><div class="acciones">
                <a href="<?= url('perfil', ['editar' => $a['id']]) ?>" class="btn btn-sm btn-light" title="Modificar"><i class="bi bi-pencil"></i></a>
                <form method="post" action="<?= url('perfil/avatar/estado') ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
                  <button class="btn btn-sm <?= $a['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="<?= $a['activo'] ? 'Desactivar' : 'Activar' ?>"><i class="bi bi-<?= $a['activo'] ? 'eye-slash' : 'eye' ?>"></i></button></form>
              </div></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="small text-muted mt-2 mb-0"><i class="bi bi-info-circle"></i> Desactivar un avatar no lo borra: queda guardado y puedes activarlo de nuevo.</p>
      <?php else: ?><div class="vacio-estado"><i class="bi bi-person-bounding-box"></i>Sube una imagen para crear tu avatar único.</div><?php endif; ?>
    </div>
  </div>
</div>

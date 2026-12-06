<div class="barra-herramientas">
  <p class="text-muted mb-0">Crea un set de preguntas y comparte su código QR: el jugador lo escanea y entra directo al reto.</p>
  <a href="<?= url('admin/qr/crear') ?>" class="btn btn-primary"><i class="bi bi-qr-code"></i> Nuevo reto QR</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100">
    <thead><tr><th>Código</th><th>Nombre</th><th>Tema</th><th>Nivel</th><th>Preguntas</th><th>Partidas</th><th>Estado</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($sets as $s): ?>
        <tr>
          <td class="mono fw-bold"><?= e($s['codigo']) ?></td>
          <td><?= e($s['nombre']) ?></td>
          <td><span class="etiqueta-tema" style="--c:<?= e($s['color']) ?>"><?= e($s['tema']) ?></span></td>
          <td><?= e($s['nivel']) ?></td>
          <td><?= (int) $s['num_preguntas'] ?></td>
          <td><?= (int) $s['partidas'] ?></td>
          <td><span class="estado <?= $s['activo'] ? 'on' : 'off' ?>"><?= $s['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
          <td><div class="acciones">
            <a href="<?= url('admin/qr/ver', ['id' => $s['id']]) ?>" class="btn btn-sm btn-primary" title="Ver QR"><i class="bi bi-qr-code"></i></a>
            <a href="<?= url('admin/qr/editar', ['id' => $s['id']]) ?>" class="btn btn-sm btn-light" title="Editar"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/qr/eliminar') ?>" data-confirmar="¿Eliminar este reto QR?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

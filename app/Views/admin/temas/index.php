<div class="barra-herramientas">
  <p class="text-muted mb-0">Cada tema tiene preguntas en los niveles Principiante, Novato y Experto.</p>
  <a href="<?= url('admin/temas/crear') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo tema</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100">
    <thead><tr><th>Tema</th><th>Descripción</th><th>Preguntas</th><th>Partidas</th><th>Estado</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($temas as $t): ?>
        <tr>
          <td><span class="etiqueta-tema" style="--c:<?= e($t['color']) ?>"><i class="bi <?= e($t['icono']) ?>"></i> <?= e($t['nombre']) ?></span></td>
          <td class="small text-muted"><?= e($t['descripcion']) ?></td>
          <td><a href="<?= url('admin/preguntas', ['tema' => $t['id']]) ?>"><?= (int) $t['preguntas'] ?> preguntas</a></td>
          <td><?= (int) $t['partidas'] ?></td>
          <td><span class="estado <?= $t['activo'] ? 'on' : 'off' ?>"><?= $t['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
          <td><div class="acciones">
            <a href="<?= url('admin/preguntas/crear', ['tema' => $t['id']]) ?>" class="btn btn-sm btn-light" title="Agregar pregunta"><i class="bi bi-patch-plus"></i></a>
            <a href="<?= url('admin/temas/editar', ['id' => $t['id']]) ?>" class="btn btn-sm btn-light" title="Editar"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/temas/eliminar') ?>" data-confirmar="¿Eliminar el tema «<?= e($t['nombre']) ?>» y sus preguntas?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

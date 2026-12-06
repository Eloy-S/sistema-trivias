<div class="barra-herramientas">
  <p class="text-muted mb-0">Noticias sobre gamificación y trivias que se muestran en la página pública.</p>
  <a href="<?= url('admin/noticias/crear') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva noticia</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100" data-orden="2" data-dir="desc">
    <thead><tr><th>Título</th><th>Resumen</th><th>Fecha</th><th>Estado</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($noticias as $n): ?>
        <tr>
          <td class="fw-semibold"><?= e($n['titulo']) ?></td>
          <td class="small text-muted"><?= e($n['resumen']) ?></td>
          <td data-order="<?= e($n['creado_en']) ?>"><?= fecha($n['creado_en'], 'd/m/Y') ?></td>
          <td><span class="estado <?= $n['publicada'] ? 'on' : 'off' ?>"><?= $n['publicada'] ? 'Publicada' : 'Borrador' ?></span></td>
          <td><div class="acciones">
            <a href="<?= url('noticia', ['id' => $n['id']]) ?>" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-box-arrow-up-right"></i></a>
            <a href="<?= url('admin/noticias/editar', ['id' => $n['id']]) ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/noticias/eliminar') ?>" data-confirmar="¿Eliminar esta noticia?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $n['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

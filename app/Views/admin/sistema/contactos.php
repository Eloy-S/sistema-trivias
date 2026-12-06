<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100" data-orden="4" data-dir="desc">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Asunto</th><th>Mensaje</th><th>Fecha</th><th class="no-ordenar"></th></tr></thead>
    <tbody><?php foreach ($mensajes as $m): ?>
      <tr class="<?= $m['leido'] ? '' : 'fw-semibold' ?>"><td><?= e($m['nombre']) ?></td><td><a href="mailto:<?= e($m['correo']) ?>"><?= e($m['correo']) ?></a></td><td><?= e($m['asunto']) ?></td><td class="small" style="max-width:360px"><?= nl2br(e($m['mensaje'])) ?></td><td data-order="<?= e($m['creado_en']) ?>"><?= fecha($m['creado_en']) ?></td>
        <td><?php if (!$m['leido']): ?><form method="post" action="<?= url('admin/contactos/leido') ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn btn-sm btn-light"><i class="bi bi-check2-all"></i> Leído</button></form><?php else: ?><span class="estado on">Leído</span><?php endif; ?></td></tr>
    <?php endforeach; ?></tbody>
  </table>
</div>

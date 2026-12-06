<?php $emojis = ['medio' => '😐', 'regular' => '🙂', 'mucho' => '😄', 'bastante' => '🤩'];
$matriz = [];
foreach ($resumen as $r) { $matriz[$r['objetivo']][$r['valoracion']] = (int) $r['total']; } ?>
<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-emoji-smile text-violeta"></i> ¿Qué tanto les gustó?</div>
      <table class="table align-middle mb-0">
        <thead><tr class="small text-muted"><th>Calificado</th><?php foreach (VALORACIONES as $k => $v): ?><th class="text-center"><?= $emojis[$k] ?> <?= $v ?></th><?php endforeach; ?></tr></thead>
        <tbody><?php foreach ($matriz as $obj => $vals): ?><tr><td class="fw-semibold"><?= e($obj) ?></td><?php foreach (VALORACIONES as $k => $v): ?><td class="text-center"><?= $vals[$k] ?? 0 ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-lightbulb text-warning"></i> Temas sugeridos por los jugadores</div>
      <?php foreach ($sugerencias as $s): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= e($s['tema']) ?></span><span class="badge bg-lila text-violeta"><?= (int) $s['votos'] ?> voto(s)</span></div><?php endforeach; ?>
      <?php if (!$sugerencias): ?><div class="vacio-estado">Sin sugerencias aún.</div><?php endif; ?>
    </div>
  </div>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100" data-orden="5" data-dir="desc">
    <thead><tr><th>Jugador</th><th>Calificó</th><th>Valoración</th><th>Comentario</th><th>Tema sugerido</th><th>Fecha</th></tr></thead>
    <tbody><?php foreach ($calificaciones as $c): ?>
      <tr><td>@<?= e($c['alias']) ?></td><td><?= e($c['objetivo']) ?></td><td><?= $emojis[$c['valoracion']] ?> <?= VALORACIONES[$c['valoracion']] ?></td><td class="small"><?= e($c['comentario'] ?? '—') ?></td><td><?= e($c['sugerencia_tema'] ?? '—') ?></td><td data-order="<?= e($c['creado_en']) ?>"><?= fecha($c['creado_en']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table>
</div>

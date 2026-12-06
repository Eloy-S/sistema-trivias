<h2 class="mb-1">Ranking de jugadores</h2>
<p class="text-muted">Compara tu avance con el de otros jugadores y tu posición en los temas que tienen en común.</p>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-trophy-fill text-warning"></i> Ranking global por puntos</div>
      <?php $top = array_slice($global, 0, 3); if (count($top) === 3): ?>
        <div class="podio">
          <?php foreach ([1, 0, 2] as $i): $r = $top[$i]; ?>
            <div class="lugar l<?= $i + 1 ?>"><img src="<?= asset($r['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt=""><div class="fw-bold mt-1">@<?= e($r['alias']) ?></div><small class="text-muted"><?= number_format($r['puntos_totales']) ?> pts</small><div class="bloque"><?= $i + 1 ?></div></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php foreach ($global as $i => $r): ?>
        <div class="ranking-fila <?= (int) $r['id'] === $yo ? 'yo' : '' ?>">
          <span class="pos p<?= $i + 1 ?>"><?= $i + 1 ?></span>
          <img src="<?= asset($r['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" alt="">
          <div class="flex-grow-1"><b>@<?= e($r['alias']) ?></b><?= (int) $r['id'] === $yo ? ' <span class="badge bg-primary">Tú</span>' : '' ?><div class="small text-muted"><?= (int) $r['partidas'] ?> partidas · <?= (int) $r['premios'] ?> insignias</div></div>
          <b><?= number_format($r['puntos_totales']) ?></b>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="col-lg-7">
    <?php foreach ($porTema as $pt): $t = $pt['tema'];
      $miPos = array_search($yo, array_map('intval', array_column($pt['ranking'], 'id')), true); ?>
      <div class="tarjeta tarjeta-cuerpo mb-4">
        <div class="tarjeta-titulo">
          <span class="etiqueta-tema" style="--c: <?= e($t['color']) ?>"><i class="bi <?= e($t['icono']) ?>"></i> <?= e($t['nombre']) ?></span>
          <?php if ($pt['comun']): ?><span class="badge text-bg-success ms-1">Tema en común</span><?php endif; ?>
          <span class="ms-auto small text-muted"><?= $miPos !== false ? 'Tu posición: <b class="text-dark">#' . ($miPos + 1) . '</b> de ' . count($pt['ranking']) : 'Aún no juegas este tema' ?></span>
        </div>
        <?php if ($pt['ranking']): ?>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead><tr class="small text-muted"><th>#</th><th>Jugador</th><th style="width:35%">Avance del tema</th><th class="text-end">Mejor %</th><th class="text-end">Puntos</th></tr></thead>
            <tbody>
              <?php foreach ($pt['ranking'] as $i => $r): $av = round($r['niveles_aprobados'] / max(1, $totalNiveles) * 100); ?>
                <tr class="<?= (int) $r['id'] === $yo ? 'table-active fw-bold' : '' ?>">
                  <td><?= $i + 1 ?></td>
                  <td><img src="<?= asset($r['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" style="width:28px;border-radius:8px" alt=""> @<?= e($r['alias']) ?></td>
                  <td><div class="d-flex align-items-center gap-2"><div class="barra-avance flex-grow-1" style="height:8px"><div style="width:0;--c:<?= e($t['color']) ?>" data-valor="<?= $av ?>"></div></div><small><?= $av ?>%</small></div></td>
                  <td class="text-end"><?= (float) $r['mejor'] ?>%</td>
                  <td class="text-end"><?= (int) $r['puntos'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?><div class="vacio-estado py-3">Nadie ha jugado este tema todavía.</div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

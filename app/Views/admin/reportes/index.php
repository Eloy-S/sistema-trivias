<div class="barra-herramientas">
  <p class="text-muted mb-0">Avance de los jugadores por tema y nivel, con tiempos de respuesta y entre niveles.</p>
  <a href="<?= url('admin/reportes/excel') ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Descargar reporte en Excel</a>
</div>
<div class="row g-3 mb-4">
  <?php foreach ([
      ['people-fill', 'g-violeta', $kpi['jugadores'], 'Total de jugadores'],
      ['controller', 'g-coral', $kpi['partidas'], 'Total de partidas'],
      ['speedometer', 'g-amarillo', $kpi['promedio_puntaje'] ?? 0, 'Promedio de puntuación'],
      ['fire', 'g-verde', $kpi['categoria_popular'], 'Categoría popular'],
      ['stopwatch', 'g-azul', ($kpi['prom_respuesta_seg'] ?? 0) . ' s', 'Tiempo prom. de respuesta'],
  ] as [$i, $g, $v, $t]): ?>
    <div class="col-sm-6 col-xl"><div class="tarjeta kpi"><div class="ico <?= $g ?>"><i class="bi bi-<?= $i ?>"></i></div><div><b><?= e($v) ?></b><span><?= $t ?></span></div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-diagram-3 text-violeta"></i> Distribución de jugadores por nivel</div>
      <canvas id="grafDist" height="210"></canvas>
      <p class="small text-muted mt-2 mb-0">Nivel en el que está cada jugador = el nivel más alto que tiene desbloqueado.</p>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-bar-chart-line text-violeta"></i> Popularidad de las categorías</div>
      <canvas id="grafPop" height="190"></canvas>
    </div>
  </div>
</div>

<div class="tarjeta tabla-wrap">
  <div class="tarjeta-titulo px-1"><i class="bi bi-table text-violeta"></i> Avance de jugadores por tema · nivel</div>
  <table class="table tabla-datos w-100" data-orden="5" data-dir="desc">
    <thead><tr><th>Jugador</th><th>Tema</th><th>Nivel actual</th><th>% avance</th><th>Partidas</th><th>Mejor %</th><th>Prom. respuesta</th><th>Tiempo jugado</th><th>Tiempo entre niveles</th></tr></thead>
    <tbody>
      <?php foreach ($avance as $f): ?>
        <tr>
          <td><b>@<?= e($f['alias']) ?></b><div class="small text-muted"><?= e($f['nombre']) ?></div></td>
          <td><?= e($f['tema']) ?></td>
          <td><span class="nivel-pill <?= $f['nivel_actual'] === 'Completado' ? 'aprobado' : 'disponible' ?>"><?= e($f['nivel_actual']) ?></span></td>
          <td data-order="<?= $f['avance'] ?>" style="min-width:130px"><div class="d-flex align-items-center gap-2"><div class="barra-avance flex-grow-1" style="height:8px"><div style="width:0" data-valor="<?= $f['avance'] ?>"></div></div><small class="fw-bold"><?= $f['avance'] ?>%</small></div></td>
          <td><?= (int) $f['partidas'] ?></td>
          <td><?= (float) $f['mejor_porcentaje'] ?>%</td>
          <td data-order="<?= $f['prom_respuesta_seg'] ?>"><?= $f['prom_respuesta_seg'] !== null ? $f['prom_respuesta_seg'] . ' s' : '—' ?></td>
          <td data-order="<?= (int) $f['tiempo_total_seg'] ?>"><?= duracion((float) $f['tiempo_total_seg']) ?></td>
          <td><?php foreach ($f['transiciones'] as $t): ?><span class="chip-transicion" title="<?= e($t['de']) ?> → <?= e($t['a']) ?>"><?= e(mb_substr($t['de'], 0, 5)) ?>→<?= e(mb_substr($t['a'], 0, 5)) ?>: <?= duracion($t['segundos']) ?></span><?php endforeach; ?><?= $f['transiciones'] ? '' : '<small class="text-muted">Sin niveles aprobados</small>' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="<?= asset('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  Chart.defaults.font.family = 'Outfit';
  new Chart(document.getElementById('grafDist'), {
    type: 'bar',
    data: { labels: <?= json_encode(array_column($distribucion, 'nivel')) ?>, datasets: [{ label: 'Jugadores', data: <?= json_encode(array_map('intval', array_column($distribucion, 'total'))) ?>, backgroundColor: ['#8B6CF0', '#FFC93C', '#FF6B6B'], borderRadius: 12 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });
  new Chart(document.getElementById('grafPop'), {
    type: 'polarArea',
    data: { labels: <?= json_encode(array_column($porTema, 'nombre')) ?>, datasets: [{ data: <?= json_encode(array_map('intval', array_column($porTema, 'partidas'))) ?>, backgroundColor: <?= json_encode(array_map(fn ($c) => $c . 'CC', array_column($porTema, 'color'))) ?> }] },
    options: { plugins: { legend: { position: 'right' } } }
  });
});
</script>

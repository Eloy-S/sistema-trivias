<div class="row g-3 mb-4">
  <?php foreach ([
      ['people-fill', 'g-violeta', $kpi['jugadores'], 'Total de jugadores'],
      ['controller', 'g-coral', $kpi['partidas'], 'Total de partidas'],
      ['speedometer', 'g-amarillo', $kpi['promedio_puntaje'] ?? 0, 'Promedio de puntuación'],
      ['fire', 'g-verde', $kpi['categoria_popular'], 'Categoría popular'],
  ] as [$i, $g, $v, $t]): ?>
    <div class="col-sm-6 col-xl-3"><div class="tarjeta kpi"><div class="ico <?= $g ?>"><i class="bi bi-<?= $i ?>"></i></div><div><b><?= e($v) ?></b><span><?= $t ?></span></div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-pie-chart text-violeta"></i> Jugadores por nivel en el que están</div>
      <canvas id="grafNiveles" height="220"></canvas>
      <div class="d-flex justify-content-around mt-3 text-center">
        <?php foreach ($distribucion as $d): ?><div><b class="fs-4"><?= $d['total'] ?></b><div class="small text-muted"><?= e($d['nivel']) ?></div></div><?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="tarjeta tarjeta-cuerpo h-100">
      <div class="tarjeta-titulo"><i class="bi bi-bar-chart text-violeta"></i> Partidas y % promedio por tema</div>
      <canvas id="grafTemas" height="200"></canvas>
    </div>
  </div>
  <div class="col-12">
    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-activity text-violeta"></i> Últimas partidas <a href="<?= url('admin/reportes') ?>" class="ms-auto small">Ver reportes completos →</a></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr class="small text-muted"><th>Jugador</th><th>Tema</th><th>Nivel</th><th>Aciertos</th><th>Puntaje</th><th>Duración</th><th>Fecha</th><th>Resultado</th></tr></thead>
          <tbody>
          <?php foreach ($recientes as $p): ?>
            <tr><td>@<?= e($p['alias']) ?></td><td><span class="etiqueta-tema" style="--c:<?= e($p['color']) ?>"><?= e($p['tema']) ?></span></td><td><?= e($p['nivel']) ?></td>
              <td><?= (int) $p['correctas'] ?>/<?= (int) $p['total_preguntas'] ?></td><td><?= (int) $p['puntaje'] ?></td><td><?= duracion((float) $p['duracion_seg']) ?></td><td><?= fecha($p['fin']) ?></td>
              <td><span class="estado <?= $p['aprobada'] ? 'on' : 'off' ?>"><?= $p['aprobada'] ? 'Aprobada' : 'Reprobada' ?></span></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="<?= asset('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  Chart.defaults.font.family = 'Outfit';
  new Chart(document.getElementById('grafNiveles'), {
    type: 'doughnut',
    data: { labels: <?= json_encode(array_column($distribucion, 'nivel')) ?>,
      datasets: [{ data: <?= json_encode(array_map('intval', array_column($distribucion, 'total'))) ?>, backgroundColor: ['#8B6CF0', '#FFC93C', '#FF6B6B', '#12B886', '#2E86DE'], borderWidth: 0 }] },
    options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
  });
  new Chart(document.getElementById('grafTemas'), {
    data: { labels: <?= json_encode(array_column($porTema, 'nombre')) ?>,
      datasets: [
        { type: 'bar', label: 'Partidas', data: <?= json_encode(array_map('intval', array_column($porTema, 'partidas'))) ?>, backgroundColor: <?= json_encode(array_column($porTema, 'color')) ?>, borderRadius: 10, yAxisID: 'y', order: 2 },
        { type: 'line', label: '% promedio', data: <?= json_encode(array_map('floatval', array_column($porTema, 'promedio'))) ?>, borderColor: '#1B1442', backgroundColor: '#1B1442', tension: .35, yAxisID: 'y1', order: 1, borderWidth: 3, pointRadius: 6 }
      ] },
    options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, y1: { position: 'right', min: 0, max: 100, grid: { drawOnChartArea: false } } } }
  });
});
</script>

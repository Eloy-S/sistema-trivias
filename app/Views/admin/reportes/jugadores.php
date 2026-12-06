<div class="barra-herramientas">
  <p class="text-muted mb-0">Jugadores registrados desde la página pública y su actividad.</p>
  <a href="<?= url('admin/reportes/excel') ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar a Excel</a>
</div>
<div class="tarjeta tabla-wrap mb-4">
  <table class="table tabla-datos w-100" data-orden="3" data-dir="desc">
    <thead><tr><th class="no-ordenar"></th><th>Alias</th><th>Nombre / Correo</th><th>Puntos</th><th>Partidas</th><th>Registro</th><th>Último acceso</th><th>Estado</th></tr></thead>
    <tbody>
      <?php foreach ($jugadores as $j): ?>
        <tr>
          <td><img src="<?= asset($j['avatar'] ?: 'assets/img/avatar_defecto.svg') ?>" class="miniatura" alt=""></td>
          <td class="fw-bold">@<?= e($j['alias']) ?></td>
          <td><?= e($j['nombre']) ?><div class="small text-muted"><?= e($j['correo']) ?></div></td>
          <td><?= number_format($j['puntos_totales']) ?></td>
          <td><?= (int) $j['partidas'] ?></td>
          <td data-order="<?= e($j['creado_en']) ?>"><?= fecha($j['creado_en'], 'd/m/Y') ?></td>
          <td data-order="<?= e($j['ultimo_acceso']) ?>"><?= fecha($j['ultimo_acceso']) ?></td>
          <td><span class="estado <?= $j['activo'] ? 'on' : 'off' ?>"><?= $j['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="tarjeta tabla-wrap">
  <div class="tarjeta-titulo px-1"><i class="bi bi-door-open text-violeta"></i> Jugadores que han entrado al sistema y sus temas</div>
  <table class="table tabla-datos w-100">
    <thead><tr><th>Alias</th><th>Temas jugados</th><th>Partidas</th><th>Último acceso</th></tr></thead>
    <tbody><?php foreach ($accesos as $a): ?><tr><td>@<?= e($a['alias']) ?></td><td><?= e($a['temas'] ?? '—') ?></td><td><?= (int) $a['partidas'] ?></td><td data-order="<?= e($a['ultimo_acceso']) ?>"><?= fecha($a['ultimo_acceso']) ?></td></tr><?php endforeach; ?></tbody>
  </table>
</div>

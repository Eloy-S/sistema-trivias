<div class="barra-herramientas">
  <form class="d-flex gap-2 flex-wrap" method="get">
    <input type="hidden" name="r" value="admin/preguntas">
    <select name="tema" class="form-select" onchange="this.form.submit()"><option value="">Todos los temas</option>
      <?php foreach ($temas as $t): ?><option value="<?= $t['id'] ?>" <?= $filtroTema == $t['id'] ? 'selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach; ?></select>
    <select name="nivel" class="form-select" onchange="this.form.submit()"><option value="">Todos los niveles</option>
      <?php foreach ($niveles as $n): ?><option value="<?= $n['id'] ?>" <?= $filtroNivel == $n['id'] ? 'selected' : '' ?>><?= e($n['nombre']) ?></option><?php endforeach; ?></select>
  </form>
  <a href="<?= url('admin/preguntas/crear', array_filter(['tema' => $filtroTema, 'nivel' => $filtroNivel])) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva pregunta</a>
</div>
<div class="tarjeta tabla-wrap">
  <table class="table tabla-datos w-100">
    <thead><tr><th>#</th><th>Tema</th><th>Nivel</th><th>Tipo</th><th>Enunciado</th><th>Pts</th><th>Tiempo</th><th>Estado</th><th class="no-ordenar text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($preguntas as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><span class="etiqueta-tema" style="--c:<?= e($p['color']) ?>"><?= e($p['tema']) ?></span></td>
          <td data-order="<?= $p['orden'] ?>"><?= e($p['nivel']) ?></td>
          <td><?= $p['tipo'] === 'verdadero_falso' ? '<span class="badge text-bg-info">V / F</span>' : '<span class="badge bg-lila text-violeta">Opción múltiple</span>' ?></td>
          <td style="max-width:380px"><?= e($p['enunciado']) ?></td>
          <td><?= (int) $p['puntos'] ?></td>
          <td><?= (int) $p['tiempo_limite'] ?> s</td>
          <td><span class="estado <?= $p['activo'] ? 'on' : 'off' ?>"><?= $p['activo'] ? 'Activa' : 'Inactiva' ?></span></td>
          <td><div class="acciones">
            <a href="<?= url('admin/preguntas/editar', ['id' => $p['id']]) ?>" class="btn btn-sm btn-light" title="Editar"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/preguntas/estado') ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-light" title="Activar/Desactivar"><i class="bi bi-<?= $p['activo'] ? 'eye-slash' : 'eye' ?>"></i></button></form>
            <form method="post" action="<?= url('admin/preguntas/eliminar') ?>" data-confirmar="¿Eliminar esta pregunta?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

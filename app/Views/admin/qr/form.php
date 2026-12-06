<?php $edit = $s !== null;
$ts = (int) \App\Core\Sesion::viejo('tema_id', $s['tema_id'] ?? 0);
$ns = (int) \App\Core\Sesion::viejo('nivel_id', $s['nivel_id'] ?? 0);
$sel = array_map('intval', (array) \App\Core\Sesion::viejo('preguntas', $seleccionadas)); ?>
<a href="<?= url('admin/qr') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/qr/actualizar' : 'admin/qr/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $s['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-5"><label class="form-label">Nombre del reto</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre', $s['nombre'] ?? '') ?>" placeholder="ej. Reto Feria Tecnológica"><?= error_campo('nombre') ?></div>
    <div class="col-md-3"><label class="form-label">Tema</label><select name="tema_id" id="fTema" class="form-select<?= clase_error('tema_id') ?>"><option value="">Selecciona…</option><?php foreach ($temas as $t): ?><option value="<?= $t['id'] ?>" <?= $ts === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('tema_id') ?></div>
    <div class="col-md-2"><label class="form-label">Nivel</label><select name="nivel_id" id="fNivel" class="form-select<?= clase_error('nivel_id') ?>"><option value="">Selecciona…</option><?php foreach ($niveles as $n): ?><option value="<?= $n['id'] ?>" <?= $ns === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('nivel_id') ?></div>
    <div class="col-md-2 d-flex align-items-end"><div class="form-check form-switch"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= ($s['activo'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Activo</label></div></div>
    <div class="col-12">
      <label class="form-label">Preguntas del set <span class="text-muted fw-normal">(solo se muestran las del tema y nivel elegidos)</span></label>
      <?= error_campo('preguntas') ?>
      <div class="border rounded-4 p-2" style="max-height:380px;overflow:auto" id="listaPreg">
        <?php foreach ($preguntas as $p): ?>
          <label class="d-flex gap-2 p-2 rounded-3 preg-item" data-tema="<?= $p['tema_id'] ?>" data-nivel="<?= $p['nivel_id'] ?>">
            <input type="checkbox" class="form-check-input mt-1" name="preguntas[]" value="<?= $p['id'] ?>" <?= in_array((int) $p['id'], $sel, true) ? 'checked' : '' ?>>
            <span><?= e($p['enunciado']) ?> <small class="text-muted">(<?= $p['tipo'] === 'verdadero_falso' ? 'V/F' : 'Opción múltiple' ?>)</small></span>
          </label>
        <?php endforeach; ?>
        <div id="sinPreg" class="vacio-estado py-3">Elige un tema y un nivel para ver sus preguntas.</div>
      </div>
      <button type="button" class="btn btn-sm btn-light mt-2" id="marcarTodas">Marcar todas las visibles</button>
    </div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-qr-code"></i> Guardar y generar QR</button></div>
  </div>
</form>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const t = document.getElementById('fTema'), n = document.getElementById('fNivel');
  const filtrar = () => {
    let visibles = 0;
    document.querySelectorAll('.preg-item').forEach(el => {
      const ok = el.dataset.tema === t.value && el.dataset.nivel === n.value;
      el.style.display = ok ? '' : 'none';
      if (!ok) el.querySelector('input').checked = false;
      visibles += ok;
    });
    document.getElementById('sinPreg').style.display = visibles ? 'none' : '';
  };
  t.addEventListener('change', filtrar); n.addEventListener('change', filtrar); filtrar();
  document.getElementById('marcarTodas').addEventListener('click', () =>
    document.querySelectorAll('.preg-item').forEach(el => { if (el.style.display !== 'none') el.querySelector('input').checked = true; }));
});
</script>

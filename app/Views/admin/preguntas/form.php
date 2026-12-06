<?php
use App\Core\Sesion;
$edit = $p !== null;
$tipo = Sesion::viejo('tipo', $p['tipo'] ?? 'opcion_multiple');
$temaSel = (int) Sesion::viejo('tema_id', $p['tema_id'] ?? ($_GET['tema'] ?? 0));
$nivelSel = (int) Sesion::viejo('nivel_id', $p['nivel_id'] ?? ($_GET['nivel'] ?? 0));
// opciones para el formulario
$textos = Sesion::viejo('opciones', null);
$correcta = Sesion::viejo('correcta', null);
$vf = Sesion::viejo('respuesta_vf', '');
if ($textos === null) {
    $textos = [];
    foreach ($opciones as $i => $o) {
        $textos[] = $o['texto'];
        if ($o['es_correcta']) { $correcta = $i; $vf = strtolower($o['texto']); }
    }
    if ($tipo === 'verdadero_falso') { $textos = []; }
}
while (count($textos) < 4) { $textos[] = ''; }
?>
<a href="<?= url('admin/preguntas') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/preguntas/actualizar' : 'admin/preguntas/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:900px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">Tema</label>
      <select name="tema_id" class="form-select<?= clase_error('tema_id') ?>"><option value="">Selecciona…</option>
        <?php foreach ($temas as $t): ?><option value="<?= $t['id'] ?>" <?= $temaSel === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('tema_id') ?></div>
    <div class="col-md-4"><label class="form-label">Nivel de conocimiento</label>
      <select name="nivel_id" class="form-select<?= clase_error('nivel_id') ?>"><option value="">Selecciona…</option>
        <?php foreach ($niveles as $n): ?><option value="<?= $n['id'] ?>" <?= $nivelSel === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['nombre']) ?></option><?php endforeach; ?></select><?= error_campo('nivel_id') ?></div>
    <div class="col-md-4"><label class="form-label">Tipo de pregunta</label>
      <select name="tipo" id="tipo" class="form-select">
        <option value="opcion_multiple" <?= $tipo === 'opcion_multiple' ? 'selected' : '' ?>>Escoger la mejor respuesta</option>
        <option value="verdadero_falso" <?= $tipo === 'verdadero_falso' ? 'selected' : '' ?>>Verdadero o falso</option>
      </select></div>
    <div class="col-12"><label class="form-label">Enunciado</label><textarea name="enunciado" rows="2" class="form-control<?= clase_error('enunciado') ?>"><?= viejo('enunciado', $p['enunciado'] ?? '') ?></textarea><?= error_campo('enunciado') ?></div>

    <div class="col-12" id="bloqueMultiple">
      <label class="form-label">Opciones <span class="text-muted fw-normal">(marca la correcta)</span></label>
      <div id="listaOpciones">
        <?php foreach ($textos as $i => $txt): ?>
          <div class="opcion-editor"><input class="form-check-input" type="radio" name="correcta" value="<?= $i ?>" <?= (string) $correcta === (string) $i ? 'checked' : '' ?> title="Correcta">
            <span class="badge bg-lila text-violeta"><?= chr(65 + $i) ?></span><input name="opciones[]" class="form-control" value="<?= e($txt) ?>" placeholder="Opción <?= chr(65 + $i) ?>"></div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="btn btn-sm btn-light" id="agregarOpcion"><i class="bi bi-plus"></i> Agregar opción</button>
      <?= error_campo('opciones') ?>
    </div>
    <div class="col-12" id="bloqueVF">
      <label class="form-label">La afirmación es…</label>
      <div class="d-flex gap-3">
        <div class="form-check"><input class="form-check-input" type="radio" name="respuesta_vf" id="vfv" value="verdadero" <?= $vf === 'verdadero' ? 'checked' : '' ?>><label class="form-check-label" for="vfv">Verdadera</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="respuesta_vf" id="vff" value="falso" <?= $vf === 'falso' ? 'checked' : '' ?>><label class="form-check-label" for="vff">Falsa</label></div>
      </div><?= error_campo('respuesta_vf') ?>
    </div>

    <div class="col-12"><label class="form-label">Explicación (se muestra después de responder)</label><textarea name="explicacion" rows="2" class="form-control<?= clase_error('explicacion') ?>"><?= viejo('explicacion', $p['explicacion'] ?? '') ?></textarea><?= error_campo('explicacion') ?></div>
    <div class="col-md-4"><label class="form-label">Puntos</label><input type="number" name="puntos" min="1" class="form-control<?= clase_error('puntos') ?>" value="<?= viejo('puntos', $p['puntos'] ?? 10) ?>"><?= error_campo('puntos') ?></div>
    <div class="col-md-4"><label class="form-label">Tiempo límite (segundos)</label><input type="number" name="tiempo_limite" min="5" class="form-control<?= clase_error('tiempo_limite') ?>" value="<?= viejo('tiempo_limite', $p['tiempo_limite'] ?? 30) ?>"><?= error_campo('tiempo_limite') ?></div>
    <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch"><input type="hidden" name="activo" value="0"><input class="form-check-input" type="checkbox" name="activo" value="1" id="act" <?= ($p['activo'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Pregunta activa</label></div></div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar pregunta</button></div>
  </div>
</form>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tipo = document.getElementById('tipo');
  const sync = () => {
    const vf = tipo.value === 'verdadero_falso';
    document.getElementById('bloqueMultiple').style.display = vf ? 'none' : '';
    document.getElementById('bloqueVF').style.display = vf ? '' : 'none';
  };
  tipo.addEventListener('change', sync); sync();
  document.getElementById('agregarOpcion').addEventListener('click', () => {
    const lista = document.getElementById('listaOpciones');
    const n = lista.children.length;
    if (n >= 6) return alert('Máximo 6 opciones.');
    const letra = String.fromCharCode(65 + n);
    lista.insertAdjacentHTML('beforeend', `<div class="opcion-editor"><input class="form-check-input" type="radio" name="correcta" value="${n}"><span class="badge bg-lila text-violeta">${letra}</span><input name="opciones[]" class="form-control" placeholder="Opción ${letra}"></div>`);
  });
});
</script>

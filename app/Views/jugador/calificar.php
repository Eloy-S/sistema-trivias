<?php $emojis = ['medio' => '😐', 'regular' => '🙂', 'mucho' => '😄', 'bastante' => '🤩'];
$selTema = (int) \App\Core\Sesion::viejo('tema_id', $temaSeleccionado ?? 0); $selVal = \App\Core\Sesion::viejo('valoracion'); ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <form method="post" action="<?= url('perfil/calificar') ?>" class="tarjeta tarjeta-cuerpo p-4 p-md-5" novalidate>
      <?= csrf_campo() ?>
      <h2 class="mb-1">Tu opinión cuenta ⭐</h2>
      <p class="text-muted">Califica un tema o la aplicación completa y ayúdanos a mejorar.</p>
      <div class="mb-4">
        <label class="form-label">¿Qué quieres calificar?</label>
        <select name="tema_id" class="form-select<?= clase_error('tema_id') ?>">
          <option value="">La aplicación en general</option>
          <?php foreach ($temas as $t): ?><option value="<?= $t['id'] ?>" <?= $selTema === (int) $t['id'] ? 'selected' : '' ?>>Tema: <?= e($t['nombre']) ?></option><?php endforeach; ?>
        </select><?= error_campo('tema_id') ?>
      </div>
      <div class="mb-4">
        <label class="form-label">¿Qué tanto te gustó jugar?</label>
        <div class="escala">
          <?php foreach (VALORACIONES as $k => $txt): ?>
            <input type="radio" name="valoracion" id="v_<?= $k ?>" value="<?= $k ?>" <?= $selVal === $k ? 'checked' : '' ?>>
            <label for="v_<?= $k ?>"><span class="emoji"><?= $emojis[$k] ?></span><?= $txt ?></label>
          <?php endforeach; ?>
        </div><?= error_campo('valoracion') ?>
      </div>
      <div class="mb-4"><label class="form-label">¿Qué te parece este tema? (opcional)</label>
        <textarea name="comentario" rows="3" class="form-control<?= clase_error('comentario') ?>" placeholder="Cuéntanos qué te gustó o qué mejorarías"><?= viejo('comentario') ?></textarea><?= error_campo('comentario') ?></div>
      <div class="mb-4"><label class="form-label">¿Consideras que podemos agregar otro tema? Por favor agrégalo aquí</label>
        <input name="sugerencia_tema" class="form-control<?= clase_error('sugerencia_tema') ?>" value="<?= viejo('sugerencia_tema') ?>" placeholder="ej. Python, React, Bases de datos…"><?= error_campo('sugerencia_tema') ?></div>
      <button class="btn btn-jugar btn-lg w-100"><i class="bi bi-send-heart"></i> Enviar calificación</button>
    </form>
  </div>
</div>

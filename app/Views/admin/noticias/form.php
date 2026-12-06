<?php $edit = $n !== null; ?>
<a href="<?= url('admin/noticias') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<form method="post" action="<?= url($edit ? 'admin/noticias/actualizar' : 'admin/noticias/guardar') ?>" class="tarjeta tarjeta-cuerpo mt-3" style="max-width:860px" novalidate>
  <?= csrf_campo() ?><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $n['id'] ?>"><?php endif; ?>
  <div class="mb-3"><label class="form-label">Título</label><input name="titulo" class="form-control<?= clase_error('titulo') ?>" value="<?= viejo('titulo', $n['titulo'] ?? '') ?>"><?= error_campo('titulo') ?></div>
  <div class="mb-3"><label class="form-label">Resumen</label><input name="resumen" class="form-control<?= clase_error('resumen') ?>" value="<?= viejo('resumen', $n['resumen'] ?? '') ?>"><?= error_campo('resumen') ?></div>
  <div class="mb-3"><label class="form-label">Contenido</label><textarea name="contenido" rows="8" class="form-control<?= clase_error('contenido') ?>"><?= viejo('contenido', $n['contenido'] ?? '') ?></textarea><?= error_campo('contenido') ?></div>
  <div class="mb-3"><label class="form-label">Enlace de la fuente (opcional)</label><input name="fuente_url" class="form-control<?= clase_error('fuente_url') ?>" value="<?= viejo('fuente_url', $n['fuente_url'] ?? '') ?>" placeholder="https://..."><?= error_campo('fuente_url') ?></div>
  <div class="form-check form-switch mb-3"><input type="hidden" name="publicada" value="0"><input class="form-check-input" type="checkbox" name="publicada" value="1" id="pub" <?= ($n['publicada'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="pub">Publicada</label></div>
  <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
</form>

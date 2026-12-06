<section class="seccion">
  <div class="container" style="max-width: 780px">
    <a href="<?= url('inicio') ?>#noticias" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver a noticias</a>
    <article class="tarjeta tarjeta-cuerpo mt-3 p-4 p-md-5">
      <span class="text-violeta fw-semibold small"><?= fecha($noticia['creado_en'], 'd/m/Y') ?></span>
      <h1 class="mt-2"><?= e($noticia['titulo']) ?></h1>
      <p class="lead text-muted"><?= e($noticia['resumen']) ?></p>
      <hr>
      <div class="fs-5" style="line-height:1.7"><?= nl2br(e($noticia['contenido'])) ?></div>
      <?php if ($noticia['fuente_url']): ?>
        <p class="mt-4 small">Fuente: <a href="<?= e($noticia['fuente_url']) ?>" target="_blank" rel="noopener"><?= e($noticia['fuente_url']) ?></a></p>
      <?php endif; ?>
      <a href="<?= url('jugador/registro') ?>" class="btn btn-jugar mt-3"><i class="bi bi-controller"></i> Pruébalo jugando</a>
    </article>
  </div>
</section>

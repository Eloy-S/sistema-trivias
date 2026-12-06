<div class="barra-herramientas">
  <p class="text-muted mb-0">Cada premio corresponde al éxito de un nivel en un tema y suma puntos de bonificación.</p>
  <a href="<?= url('admin/premios/crear') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo premio</a>
</div>
<div class="row g-4">
  <?php foreach ($premios as $p): ?>
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="premio-card <?= $p['activo'] ? '' : 'bloqueado' ?>">
        <img src="<?= asset($p['imagen']) ?>" alt="">
        <h6 class="fw-bold mt-2 mb-1"><?= e($p['nombre']) ?></h6>
        <div class="mb-2"><span class="etiqueta-tema" style="--c:<?= e($p['color']) ?>"><?= e($p['tema']) ?></span> <span class="nivel-pill disponible"><?= e($p['nivel']) ?></span></div>
        <div class="small text-muted mb-3">+<?= (int) $p['puntos_bonus'] ?> pts · otorgado <?= (int) $p['otorgados'] ?> vez/veces</div>
        <div class="acciones justify-content-center">
          <a href="<?= url('admin/premios/editar', ['id' => $p['id']]) ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i> Editar</a>
          <form method="post" action="<?= url('admin/premios/eliminar') ?>" data-confirmar="¿Eliminar este premio?"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

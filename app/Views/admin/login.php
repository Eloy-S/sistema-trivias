<div class="auth-caja">
  <div class="text-center">
    <img src="<?= asset('assets/img/logo.svg') ?>" class="auth-logo" alt="">
    <h1>Panel administrativo</h1>
    <p class="sub">Acceso exclusivo para usuarios administrativos y operativos.</p>
  </div>
  <form method="post" action="<?= url('admin/login') ?>" novalidate class="mt-4">
    <?= csrf_campo() ?>
    <div class="mb-3"><label class="form-label">Correo</label>
      <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
      <input type="email" name="correo" class="form-control<?= clase_error('correo') ?>" value="<?= viejo('correo') ?>" autofocus></div><?= error_campo('correo') ?></div>
    <div class="mb-4"><label class="form-label">Contraseña</label>
      <div class="input-group"><span class="input-group-text"><i class="bi bi-key"></i></span>
      <input type="password" name="password" id="pwd" class="form-control<?= clase_error('password') ?>">
      <button type="button" class="btn btn-light border" onclick="const p=document.getElementById('pwd');p.type=p.type==='password'?'text':'password'"><i class="bi bi-eye"></i></button></div><?= error_campo('password') ?></div>
    <button class="btn btn-primary w-100 btn-lg"><i class="bi bi-box-arrow-in-right"></i> Ingresar</button>
  </form>
  <div class="alert bg-lila border-0 small mt-3 mb-0"><b>Demo:</b> admin@trivias.com · <code>Admin123*</code><br>operador@trivias.com · <code>Operador123*</code></div>
  <p class="text-center mt-3 mb-0 small"><a href="<?= url('inicio') ?>"><i class="bi bi-arrow-left"></i> Volver al sitio público</a></p>
</div>

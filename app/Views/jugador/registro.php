<section class="auth-pagina">
  <div class="container d-flex justify-content-center">
    <div class="auth-caja ancha">
      <div class="text-center">
        <img src="<?= asset('assets/img/logo.svg') ?>" class="auth-logo" alt="">
        <h1>Crea tu cuenta de jugador</h1>
        <p class="sub">Regístrate gratis, elige tu avatar y empieza por el nivel Principiante.</p>
      </div>
      <form method="post" action="<?= url('jugador/registro') ?>" novalidate class="mt-4">
        <?= csrf_campo() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nombre completo</label>
            <input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre') ?>" autofocus><?= error_campo('nombre') ?></div>
          <div class="col-md-6"><label class="form-label">Alias (nombre de jugador)</label>
            <div class="input-group"><span class="input-group-text">@</span><input name="alias" class="form-control<?= clase_error('alias') ?>" value="<?= viejo('alias') ?>" placeholder="ej. dev_ana"></div><?= error_campo('alias') ?></div>
          <div class="col-12"><label class="form-label">Correo electrónico</label>
            <input type="email" name="correo" class="form-control<?= clase_error('correo') ?>" value="<?= viejo('correo') ?>"><?= error_campo('correo') ?></div>
          <div class="col-md-6"><label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control<?= clase_error('password') ?>"><?= error_campo('password') ?>
            <div class="form-text">Mínimo 8 caracteres con mayúscula, minúscula y número.</div></div>
          <div class="col-md-6"><label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmacion" class="form-control<?= clase_error('password_confirmacion') ?>"><?= error_campo('password_confirmacion') ?></div>
          <div class="col-12">
            <label class="form-label">Elige tu avatar <span class="text-muted fw-normal">(luego puedes subir uno propio)</span></label>
            <div class="selector-avatar">
              <?php $sel = (int) \App\Core\Sesion::viejo('avatar_id', 1); foreach ($avatares as $a): ?>
                <label title="<?= e($a['nombre']) ?>"><input type="radio" name="avatar_id" value="<?= $a['id'] ?>" <?= $sel === (int) $a['id'] ? 'checked' : '' ?>><img src="<?= asset($a['imagen']) ?>" alt="<?= e($a['nombre']) ?>"></label>
              <?php endforeach; ?>
            </div><?= error_campo('avatar_id') ?>
          </div>
          <div class="col-12"><button class="btn btn-jugar w-100 btn-lg"><i class="bi bi-rocket-takeoff"></i> Crear cuenta y jugar</button></div>
        </div>
      </form>
      <p class="text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="<?= url('jugador/login') ?>" class="fw-semibold">Inicia sesión</a></p>
    </div>
  </div>
</section>

<section class="auth-pagina">
  <div class="container d-flex justify-content-center">
    <div class="auth-caja">
      <div class="text-center">
        <img src="<?= asset('assets/img/logo.svg') ?>" class="auth-logo" alt="">
        <h1>¡A jugar!</h1>
        <p class="sub">Inicia sesión con tu correo o alias.</p>
      </div>
      <form method="post" action="<?= url('jugador/login') ?>" novalidate class="mt-4">
        <?= csrf_campo() ?>
        <div class="mb-3"><label class="form-label">Correo o alias</label>
          <input name="login" class="form-control form-control-lg<?= clase_error('login') ?>" value="<?= viejo('login') ?>" autofocus><?= error_campo('login') ?></div>
        <div class="mb-4"><label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control form-control-lg<?= clase_error('password') ?>"><?= error_campo('password') ?></div>
        <button class="btn btn-jugar w-100 btn-lg"><i class="bi bi-controller"></i> Entrar</button>
      </form>
      <p class="text-center mt-3 mb-0">¿Eres nuevo? <a href="<?= url('jugador/registro') ?>" class="fw-semibold">Crea tu cuenta</a></p>
      <div class="alert bg-lila border-0 small mt-3 mb-0"><b>Demo:</b> alias <code>ana</code> · contraseña <code>Jugador123*</code></div>
    </div>
  </div>
</section>

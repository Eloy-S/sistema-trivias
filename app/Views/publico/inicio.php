<section class="hero">
  <span class="flotante" style="top:12%;left:4%;font-size:7rem">?</span>
  <span class="flotante" style="top:60%;left:45%;font-size:5rem;animation-delay:2s">!</span>
  <span class="flotante" style="top:20%;right:6%;font-size:9rem;animation-delay:4s">{ }</span>
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="hero-etiqueta"><i class="bi bi-stars"></i> Capacitación gamificada para desarrolladores</span>
        <h1>Aprende programación <span class="resalte">jugando trivias</span></h1>
        <p class="lead mt-3">Responde preguntas de PHP, JavaScript y Laravel, sube de Principiante a Experto, gana insignias y compite con otros jugadores. Todo desde el navegador o escaneando un código QR.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="<?= url('jugador/registro') ?>" class="btn btn-brillo btn-lg"><i class="bi bi-rocket-takeoff"></i> Empezar a jugar</a>
          <a href="#software" class="btn btn-outline-light btn-lg">Conocer más</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="tarjeta-demo">
          <div class="d-flex justify-content-between mb-3 small"><span><i class="bi bi-filetype-php"></i> PHP · Principiante</span><span><i class="bi bi-stopwatch"></i> 0:18</span></div>
          <div class="pregunta-demo">¿Con qué símbolo empiezan las variables en PHP?</div>
          <div class="op ok"><span class="letra">A</span> $ <i class="bi bi-check-circle-fill ms-auto"></i></div>
          <div class="op"><span class="letra">B</span> @</div>
          <div class="op"><span class="letra">C</span> #</div>
          <div class="mt-3 small text-white-50"><i class="bi bi-gem text-warning"></i> +14 pts por responder rápido</div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container cifras">
  <div class="row g-3">
    <div class="col-6 col-md-3"><div class="cifra"><b><?= (int) $stats['jugadores'] ?></b><span>Jugadores</span></div></div>
    <div class="col-6 col-md-3"><div class="cifra"><b><?= (int) $stats['partidas'] ?></b><span>Partidas jugadas</span></div></div>
    <div class="col-6 col-md-3"><div class="cifra"><b><?= (int) $stats['preguntas'] ?></b><span>Preguntas</span></div></div>
    <div class="col-6 col-md-3"><div class="cifra"><b><?= (int) $stats['premios_otorgados'] ?></b><span>Insignias ganadas</span></div></div>
  </div>
</div>

<section class="seccion" id="software">
  <div class="container">
    <div class="seccion-titulo">
      <div class="sobre">El software</div>
      <h2>¿Qué es <?= e(\App\Core\App::config('app.nombre')) ?>?</h2>
      <p>Una plataforma web de trivias para capacitar equipos y estudiantes de desarrollo de software, con niveles de conocimiento, premios y reportes de avance.</p>
    </div>
    <div class="row g-4">
      <?php foreach ([
          ['ladder', 'g-violeta', 'Niveles progresivos', 'Principiante → Novato → Experto. Solo avanzas cuando apruebas el nivel anterior.'],
          ['trophy', 'g-amarillo', 'Premios e insignias', 'Cada nivel superado entrega una insignia con puntos extra para motivarte.'],
          ['qr-code-scan', 'g-coral', 'Acceso por QR', 'Escanea un código en clase o en una feria y entra directo a un reto.'],
          ['bar-chart-line', 'g-verde', 'Ranking y avance', 'Mira tu % de avance por tema y tu posición frente a otros jugadores.'],
          ['stopwatch', 'g-azul', 'Contra reloj', 'Cada pregunta tiene tiempo límite; responder rápido da puntos extra.'],
          ['file-earmark-excel', 'g-violeta', 'Reportes en Excel', 'Los administradores descargan el avance y los tiempos de cada jugador.'],
      ] as [$ico, $grad, $tit, $txt]): ?>
        <div class="col-md-6 col-lg-4">
          <div class="tarjeta caracteristica">
            <div class="icono <?= $grad ?>"><i class="bi bi-<?= $ico ?>"></i></div>
            <h5><?= $tit ?></h5><p><?= $txt ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <h4 class="text-center mt-5 mb-4">Temas disponibles</h4>
    <div class="row g-3 justify-content-center">
      <?php foreach ($temas as $t): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="tema-chip" style="--c: <?= e($t['color']) ?>">
            <i class="bi <?= e($t['icono']) ?>"></i>
            <div><b class="fs-5"><?= e($t['nombre']) ?></b><div class="text-muted small"><?= e($t['descripcion']) ?></div></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="seccion importancia" id="importancia">
  <div class="container">
    <div class="seccion-titulo">
      <div class="sobre">Capacitación</div>
      <h2>¿Por qué usar trivias para capacitar?</h2>
      <p>La gamificación convierte el repaso en un reto. Estas son las razones por las que un sistema de trivias mejora los programas de formación.</p>
    </div>
    <div class="row g-3">
      <?php foreach ([
          ['Aprendizaje activo', 'Responder obliga a recordar; recuperar información fortalece la memoria mucho más que releer.'],
          ['Retroalimentación inmediata', 'Cada respuesta muestra si fue correcta y por qué, corrigiendo errores en el momento.'],
          ['Motivación constante', 'Puntos, niveles e insignias generan metas claras y ganas de seguir avanzando.'],
          ['Medición del avance', 'El capacitador ve el % de avance, los tiempos y los temas que necesitan refuerzo.'],
          ['Sesiones cortas', 'Rondas de 5 preguntas encajan en cualquier momento: microaprendizaje real.'],
          ['Sana competencia', 'El ranking impulsa la participación y crea comunidad entre los participantes.'],
      ] as $i => [$tit, $txt]): ?>
        <div class="col-md-6 col-lg-4"><div class="beneficio"><span class="num">0<?= $i + 1 ?></span><div><b><?= $tit ?></b><p><?= $txt ?></p></div></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="seccion" id="noticias">
  <div class="container">
    <div class="seccion-titulo"><div class="sobre">Noticias</div><h2>Gamificación y aprendizaje</h2></div>
    <div class="row g-4">
      <?php foreach ($noticias as $n): ?>
        <div class="col-md-6 col-lg-3">
          <a href="<?= url('noticia', ['id' => $n['id']]) ?>" class="tarjeta noticia-card">
            <div class="franja"></div>
            <div class="tarjeta-cuerpo d-flex flex-column flex-grow-1">
              <span class="fecha"><?= fecha($n['creado_en'], 'd/m/Y') ?></span>
              <h5 class="mt-2"><?= e($n['titulo']) ?></h5>
              <p class="small flex-grow-1"><?= e($n['resumen']) ?></p>
              <span class="text-violeta fw-semibold small">Leer más <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$noticias): ?><div class="vacio-estado"><i class="bi bi-newspaper"></i>Aún no hay noticias publicadas.</div><?php endif; ?>
    </div>
  </div>
</section>

<section class="seccion bg-lila" id="contacto">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <div class="sobre text-violeta fw-bold text-uppercase small">Contacto</div>
        <h2 class="mt-2">¿Quieres usarlo en tu curso o empresa?</h2>
        <p class="text-muted">Escríbenos y te ayudamos a crear tus propios temas y preguntas.</p>
        <ul class="list-unstyled mt-4 d-grid gap-3">
          <li><i class="bi bi-envelope-fill text-violeta me-2"></i> contacto@trivialab.edu.pa</li>
          <li><i class="bi bi-telephone-fill text-violeta me-2"></i> +507 560-3000</li>
          <li><i class="bi bi-geo-alt-fill text-violeta me-2"></i> Universidad Tecnológica de Panamá, Campus Víctor Levi Sasso</li>
        </ul>
      </div>
      <div class="col-lg-7">
        <form method="post" action="<?= url('contacto') ?>" class="tarjeta tarjeta-cuerpo" novalidate>
          <?= csrf_campo() ?>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombre</label><input name="nombre" class="form-control<?= clase_error('nombre') ?>" value="<?= viejo('nombre') ?>" required><?= error_campo('nombre') ?></div>
            <div class="col-md-6"><label class="form-label">Correo</label><input type="email" name="correo" class="form-control<?= clase_error('correo') ?>" value="<?= viejo('correo') ?>" required><?= error_campo('correo') ?></div>
            <div class="col-12"><label class="form-label">Asunto</label><input name="asunto" class="form-control<?= clase_error('asunto') ?>" value="<?= viejo('asunto') ?>" required><?= error_campo('asunto') ?></div>
            <div class="col-12"><label class="form-label">Mensaje</label><textarea name="mensaje" rows="4" class="form-control<?= clase_error('mensaje') ?>" required><?= viejo('mensaje') ?></textarea><?= error_campo('mensaje') ?></div>
            <div class="col-12"><button class="btn btn-primary w-100"><i class="bi bi-send"></i> Enviar mensaje</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

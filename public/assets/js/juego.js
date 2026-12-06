/**
 * Lógica de la partida en el navegador:
 * carga las preguntas (sin respuestas), controla el temporizador, envía cada respuesta
 * con su tiempo en milisegundos y muestra la corrección con sonido y animación.
 */
(function () {
  const raiz = document.getElementById('juego');
  if (!raiz) return;

  const partidaId = raiz.dataset.partida;
  const urls = { preguntas: raiz.dataset.urlPreguntas, responder: raiz.dataset.urlResponder, finalizar: raiz.dataset.urlFinalizar };
  const $ = (s) => raiz.querySelector(s);
  const LETRAS = ['A', 'B', 'C', 'D', 'E', 'F'];

  let preguntas = [];
  let indice = 0;
  let temporizador = null;
  let restante = 0;
  let inicioMs = 0;
  let bloqueado = false;
  let puntosAcumulados = 0;

  async function api(url, datos) {
    const opciones = { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } };
    if (datos) {
      const fd = new FormData();
      Object.entries({ ...datos, _csrf: window.APP.csrf }).forEach(([k, v]) => fd.append(k, v ?? ''));
      Object.assign(opciones, { method: 'POST', body: fd });
    }
    const r = await fetch(url, opciones);
    const json = await r.json().catch(() => ({ ok: false, error: 'Respuesta inválida del servidor (' + r.status + ')' }));
    if (!r.ok || !json.ok) throw new Error(json.error || 'Error de comunicación');
    return json;
  }

  function pintarProgreso() {
    const barra = $('#progreso');
    barra.innerHTML = '';
    preguntas.forEach((p, i) => {
      const s = document.createElement('span');
      if (p.resultado === true) s.className = 'ok';
      else if (p.resultado === false) s.className = 'mal';
      else if (i === indice) s.className = 'actual';
      barra.appendChild(s);
    });
    $('#contador').textContent = `${Math.min(indice + 1, preguntas.length)} / ${preguntas.length}`;
  }

  function mostrarPregunta() {
    // saltar preguntas ya respondidas (si se recargó la página)
    while (indice < preguntas.length && preguntas[indice].respondida) indice++;
    if (indice >= preguntas.length) return finalizar();

    const p = preguntas[indice];
    bloqueado = false;
    pintarProgreso();
    const esVF = p.tipo === 'verdadero_falso';
    const tarjeta = $('#tarjeta');
    tarjeta.classList.remove('tarjeta-pregunta');
    void tarjeta.offsetWidth; // reinicia la animación
    tarjeta.classList.add('tarjeta-pregunta');
    tarjeta.innerHTML = `
      <div class="d-flex justify-content-between align-items-center">
        <span class="tipo"><i class="bi ${esVF ? 'bi-toggles' : 'bi-list-check'}"></i> ${esVF ? 'Verdadero o falso' : 'Escoge la mejor respuesta'}</span>
        <span class="text-muted fw-semibold"><i class="bi bi-gem"></i> ${p.puntos} pts</span>
      </div>
      <h2></h2>
      <div class="opciones ${esVF ? 'vf' : ''}"></div>
      <div class="retro"></div>`;
    tarjeta.querySelector('h2').textContent = p.enunciado;
    const cont = tarjeta.querySelector('.opciones');
    p.opciones.forEach((o, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'opcion';
      b.dataset.id = o.id;
      const icono = esVF ? (o.texto === 'Verdadero' ? '<i class="bi bi-check-lg"></i>' : '<i class="bi bi-x-lg"></i>') : LETRAS[i];
      b.innerHTML = `<span class="letra">${icono}</span><span class="txt"></span>`;
      b.querySelector('.txt').textContent = o.texto;
      b.addEventListener('click', () => responder(o.id, b));
      cont.appendChild(b);
    });
    iniciarReloj(p.tiempo);
  }

  function iniciarReloj(segundos) {
    clearInterval(temporizador);
    restante = segundos;
    inicioMs = performance.now();
    const arco = $('#arco');
    const circ = 2 * Math.PI * 32;
    arco.style.strokeDasharray = circ;
    const pintar = () => {
      $('#segundos').textContent = restante;
      arco.style.strokeDashoffset = circ * (1 - restante / segundos);
      $('#reloj').classList.toggle('urgente', restante <= 5);
    };
    pintar();
    temporizador = setInterval(() => {
      restante--;
      if (restante <= 5 && restante > 0) Sonidos.reproducir('tic');
      pintar();
      if (restante <= 0) { clearInterval(temporizador); responder(null, null); }
    }, 1000);
  }

  async function responder(opcionId, boton) {
    if (bloqueado) return;
    bloqueado = true;
    clearInterval(temporizador);
    const tiempoMs = Math.round(performance.now() - inicioMs);
    const p = preguntas[indice];
    raiz.querySelectorAll('.opcion').forEach((b) => (b.disabled = true));
    try {
      const r = await api(urls.responder, { partida_id: partidaId, pregunta_id: p.id, opcion_id: opcionId, tiempo_ms: tiempoMs });
      p.resultado = r.correcta;
      p.respondida = true;
      const correctaBtn = raiz.querySelector(`.opcion[data-id="${r.opcion_correcta}"]`);
      if (correctaBtn) correctaBtn.classList.add('correcta');
      const retro = raiz.querySelector('.retro');
      if (r.correcta) {
        Sonidos.reproducir('correcto');
        puntosAcumulados += r.puntos;
        $('#puntos').textContent = puntosAcumulados;
        flotarPuntos(boton, '+' + r.puntos);
        retro.className = 'retro ok';
        retro.innerHTML = `<b><i class="bi bi-emoji-laughing"></i> ¡Correcto! +${r.puntos} pts</b> <small>(${(tiempoMs / 1000).toFixed(1)} s)</small>`;
      } else {
        Sonidos.reproducir('incorrecto');
        if (boton) boton.classList.add('incorrecta');
        retro.className = 'retro mal';
        retro.innerHTML = `<b><i class="bi bi-emoji-frown"></i> ${opcionId === null ? '¡Se acabó el tiempo!' : 'Incorrecto'}</b>`;
      }
      if (r.explicacion) {
        const ex = document.createElement('div');
        ex.className = 'mt-1';
        ex.textContent = r.explicacion;
        retro.appendChild(ex);
      }
      pintarProgreso();
      const sig = document.createElement('button');
      sig.className = 'btn btn-jugar mt-3';
      const ultima = indice >= preguntas.length - 1;
      sig.innerHTML = ultima ? 'Ver resultado <i class="bi bi-flag-fill"></i>' : 'Siguiente <i class="bi bi-arrow-right"></i>';
      sig.addEventListener('click', () => { Sonidos.reproducir('clic'); indice++; mostrarPregunta(); });
      retro.after(sig);
      sig.focus();
    } catch (e) {
      mostrarError(e.message);
    }
  }

  function flotarPuntos(boton, texto) {
    if (!boton) return;
    const r = boton.getBoundingClientRect();
    const el = document.createElement('div');
    el.className = 'puntos-flotantes';
    el.textContent = texto;
    el.style.left = r.right - 90 + 'px';
    el.style.top = r.top + 'px';
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 1300);
  }

  async function finalizar() {
    clearInterval(temporizador);
    $('#tarjeta').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-3 fw-semibold">Calculando tu resultado…</p></div>';
    try {
      const r = await api(urls.finalizar, { partida_id: partidaId });
      window.location.href = r.redirigir;
    } catch (e) {
      mostrarError(e.message);
    }
  }

  function mostrarError(msg) {
    $('#tarjeta').innerHTML = `<div class="alert alert-danger mb-0"><b>Ups:</b> <span></span></div>`;
    $('#tarjeta span').textContent = msg;
  }

  // Inicio
  api(urls.preguntas)
    .then((r) => {
      preguntas = r.preguntas;
      preguntas.forEach((p) => (p.resultado = p.respondida ? null : undefined));
      mostrarPregunta();
    })
    .catch((e) => mostrarError(e.message));

  window.addEventListener('beforeunload', (e) => {
    if (indice < preguntas.length && preguntas.some((p) => !p.respondida)) { e.preventDefault(); e.returnValue = ''; }
  });
})();

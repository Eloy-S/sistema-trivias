/**
 * Efectos de sonido generados con la Web Audio API (no requiere archivos de audio).
 * Uso: Sonidos.reproducir('correcto' | 'incorrecto' | 'tic' | 'victoria' | 'bien' | 'regular' | 'derrota' | 'clic')
 */
const Sonidos = (() => {
  let ctx = null;
  const activo = () => localStorage.getItem('trivia_sonido') !== 'off';

  function contexto() {
    if (!ctx) ctx = new (window.AudioContext || window.webkitAudioContext)();
    if (ctx.state === 'suspended') ctx.resume();
    return ctx;
  }

  function nota(frecuencia, inicio, duracion, tipo = 'sine', volumen = 0.18) {
    const c = contexto();
    const osc = c.createOscillator();
    const gan = c.createGain();
    osc.type = tipo;
    osc.frequency.setValueAtTime(frecuencia, c.currentTime + inicio);
    gan.gain.setValueAtTime(0.0001, c.currentTime + inicio);
    gan.gain.exponentialRampToValueAtTime(volumen, c.currentTime + inicio + 0.02);
    gan.gain.exponentialRampToValueAtTime(0.0001, c.currentTime + inicio + duracion);
    osc.connect(gan).connect(c.destination);
    osc.start(c.currentTime + inicio);
    osc.stop(c.currentTime + inicio + duracion + 0.05);
  }

  const melodias = {
    clic:       () => nota(660, 0, 0.06, 'triangle', 0.08),
    tic:        () => nota(1200, 0, 0.05, 'square', 0.04),
    correcto:   () => { nota(659, 0, 0.12, 'triangle'); nota(988, 0.1, 0.25, 'triangle'); },
    incorrecto: () => { nota(220, 0, 0.18, 'sawtooth', 0.1); nota(165, 0.15, 0.3, 'sawtooth', 0.1); },
    victoria:   () => [523, 659, 784, 1047, 784, 1047].forEach((f, i) => nota(f, i * 0.12, i === 5 ? 0.6 : 0.15, 'triangle', 0.16)),
    bien:       () => [523, 659, 784].forEach((f, i) => nota(f, i * 0.13, 0.25, 'triangle')),
    regular:    () => [440, 494, 440].forEach((f, i) => nota(f, i * 0.15, 0.2, 'sine')),
    derrota:    () => [392, 349, 311, 262].forEach((f, i) => nota(f, i * 0.2, 0.3, 'sine', 0.14)),
    premio:     () => [784, 988, 1175, 1568].forEach((f, i) => nota(f, 0.9 + i * 0.09, 0.3, 'sine', 0.12)),
  };

  return {
    reproducir(nombre) {
      if (!activo() || !melodias[nombre]) return;
      try { melodias[nombre](); } catch (e) { console.warn('Sonido no disponible', e); }
    },
    alternar() {
      localStorage.setItem('trivia_sonido', activo() ? 'off' : 'on');
      return activo();
    },
    activo,
  };
})();

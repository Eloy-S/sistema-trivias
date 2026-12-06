/* Comportamiento general: DataTables en español, confirmaciones, sonido, alertas. */
$(function () {
  // ---- jQuery DataTables en todas las tablas con la clase .tabla-datos ----
  $('table.tabla-datos').each(function () {
    const orden = $(this).data('orden');
    $(this).DataTable({
      language: { url: window.APP.base + '/assets/vendor/datatables/es-ES.json' },
      pageLength: 10,
      responsive: true,
      order: orden !== undefined ? [[orden, $(this).data('dir') || 'asc']] : [],
      columnDefs: [{ targets: 'no-ordenar', orderable: false, searchable: false }],
    });
  });

  // ---- Confirmación antes de acciones destructivas ----
  $(document).on('submit', 'form[data-confirmar]', function (e) {
    if (!confirm($(this).data('confirmar'))) e.preventDefault();
  });

  // ---- Las alertas flotantes desaparecen solas ----
  setTimeout(() => $('.toast-zona .alerta').fadeOut(600, function () { $(this).remove(); }), 6000);

  // ---- Botón de sonido ----
  const pintarSonido = () => $('#btnSonido i').attr('class', Sonidos.activo() ? 'bi bi-volume-up-fill' : 'bi bi-volume-mute-fill');
  pintarSonido();
  $('#btnSonido').on('click', () => { Sonidos.alternar(); pintarSonido(); Sonidos.reproducir('clic'); });

  // ---- Vista previa de imágenes en formularios ----
  $(document).on('change', 'input[type=file][data-preview]', function () {
    const destino = $($(this).data('preview'));
    if (this.files && this.files[0]) destino.attr('src', URL.createObjectURL(this.files[0])).removeClass('d-none');
  });

  // ---- Animar barras de avance al cargar ----
  $('.barra-avance > div[data-valor]').each(function () {
    const el = $(this);
    setTimeout(() => el.css('width', el.data('valor') + '%'), 150);
  });
});

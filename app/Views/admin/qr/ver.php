<a href="<?= url('admin/qr') ?>" class="text-violeta fw-semibold"><i class="bi bi-arrow-left"></i> Volver</a>
<div class="row g-4 mt-1">
  <div class="col-lg-5 text-center">
    <div class="qr-caja" id="zonaImprimir">
      <h4 class="mb-1"><?= e($s['nombre']) ?></h4>
      <div class="text-muted mb-3"><?= e($s['tema']) ?> · <?= e($s['nivel']) ?></div>
      <div id="qrcode"></div>
      <div class="mono fw-bold fs-5 mt-3"><?= e($s['codigo']) ?></div>
      <div class="small text-muted">Escanea para jugar</div>
    </div>
    <div class="d-flex gap-2 justify-content-center mt-3">
      <button class="btn btn-primary" onclick="descargarQR()"><i class="bi bi-download"></i> Descargar PNG</button>
      <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="tarjeta tarjeta-cuerpo">
      <div class="tarjeta-titulo"><i class="bi bi-link-45deg text-violeta"></i> Enlace del reto</div>
      <div class="input-group mb-2"><input class="form-control mono" id="enlace" value="<?= e($enlace) ?>" readonly><button class="btn btn-light border" onclick="navigator.clipboard.writeText(document.getElementById('enlace').value);this.innerHTML='<i class=\'bi bi-check2\'></i> Copiado'"><i class="bi bi-clipboard"></i> Copiar</button></div>
      <p class="small text-muted"><i class="bi bi-info-circle"></i> Si pruebas desde el celular, abre el sistema con la IP de tu computadora (ej. <code>http://192.168.1.10/...</code>) en lugar de <code>localhost</code>, para que el QR apunte a una dirección accesible desde la red.</p>
      <div class="tarjeta-titulo mt-4"><i class="bi bi-list-ol text-violeta"></i> Preguntas del set (<?= count($preguntas) ?>)</div>
      <ol class="mb-0"><?php foreach ($preguntas as $p): ?><li class="mb-1"><?= e($p['enunciado']) ?></li><?php endforeach; ?></ol>
    </div>
  </div>
</div>
<script src="<?= asset('assets/vendor/qrcode/qrcode.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  new QRCode(document.getElementById('qrcode'), { text: <?= json_encode($enlace) ?>, width: 240, height: 240, colorDark: '#1B1442', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
});
function descargarQR() {
  const c = document.querySelector('#qrcode canvas');
  const a = document.createElement('a');
  a.href = c.toDataURL('image/png'); a.download = 'qr_<?= e($s['codigo']) ?>.png'; a.click();
}
</script>
<style>@media print { body * { visibility: hidden; } #zonaImprimir, #zonaImprimir * { visibility: visible; } #zonaImprimir { position: absolute; left: 0; top: 0; box-shadow: none; } }</style>

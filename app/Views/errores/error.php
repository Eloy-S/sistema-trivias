<?php
/** @var Throwable $e  @var bool $detalle  @var int $codigo */
$titulos = [403 => 'Acceso denegado', 404 => 'Página no encontrada', 405 => 'Método no permitido', 409 => 'Conflicto', 419 => 'Sesión expirada', 422 => 'Datos inválidos'];
$titulo = $titulos[$codigo] ?? 'Error del sistema';
$mensajeUsuario = $e instanceof \App\Core\HttpException || $detalle ? $e->getMessage() : 'Ocurrió un error inesperado. El equipo técnico ya fue notificado.';
$base = function_exists('base_url') ? base_url() : '';
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($titulo) ?></title>
<link href="<?= $base ?>/assets/vendor/fonts/fonts.css" rel="stylesheet">
<link href="<?= $base ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="pagina-error">
<div class="error-caja">
  <div class="error-codigo"><?= (int) $codigo ?></div>
  <h1><?= htmlspecialchars($titulo) ?></h1>
  <p class="error-mensaje"><?= htmlspecialchars($mensajeUsuario) ?></p>
  <div class="error-acciones">
    <a href="javascript:history.back()" class="boton-error secundario">← Volver</a>
    <a href="<?= $base ?>/index.php" class="boton-error">Ir al inicio</a>
  </div>

  <?php if ($detalle && !($e instanceof \App\Core\HttpException && $codigo < 500)): ?>
  <section class="error-detalle">
    <div class="error-etiqueta">MODO DESARROLLO · detalle técnico</div>
    <table>
      <tr><th>Tipo</th><td><?= htmlspecialchars(\App\Core\ManejadorErrores::nombreNivel($e)) ?> <small>(<?= htmlspecialchars(get_class($e)) ?>)</small></td></tr>
      <tr><th>Mensaje</th><td><?= htmlspecialchars($e->getMessage()) ?></td></tr>
      <tr><th>Archivo</th><td><?= htmlspecialchars(str_replace(BASE_PATH, '', $e->getFile())) ?> : <b><?= $e->getLine() ?></b></td></tr>
      <tr><th>Petición</th><td><?= htmlspecialchars(($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . ($_SERVER['REQUEST_URI'] ?? '')) ?></td></tr>
      <?php if ($e->getPrevious()): ?><tr><th>Causa</th><td><?= htmlspecialchars($e->getPrevious()->getMessage()) ?></td></tr><?php endif; ?>
    </table>
    <?php
      $lineas = @file($e->getFile());
      if ($lineas):
        $ini = max(0, $e->getLine() - 5); ?>
      <pre class="error-codigo-fuente"><?php for ($i = $ini; $i < min(count($lineas), $e->getLine() + 4); $i++):
          $n = $i + 1; ?><span class="<?= $n === $e->getLine() ? 'linea-error' : '' ?>"><?= str_pad((string) $n, 4, ' ', STR_PAD_LEFT) ?> | <?= htmlspecialchars(rtrim($lineas[$i])) ?></span><?php endfor; ?></pre>
    <?php endif; ?>
    <details open><summary>Traza de la pila</summary><pre><?= htmlspecialchars(str_replace(BASE_PATH, '', $e->getTraceAsString())) ?></pre></details>
  </section>
  <?php endif; ?>
</div>
</body>
</html>

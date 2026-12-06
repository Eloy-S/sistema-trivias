<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Inicio') ?> · <?= e(\App\Core\App::config('app.nombre')) ?></title>
<link rel="icon" href="<?= asset('assets/img/logo.svg') ?>">
<!-- Librerías locales (public/assets/vendor): el sistema funciona sin internet -->
<link href="<?= asset('assets/vendor/fonts/fonts.css') ?>" rel="stylesheet">
<link href="<?= asset('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
<link href="<?= asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
<link href="<?= asset('assets/css/app.css') ?>?v=1" rel="stylesheet">
<script>window.APP = { base: <?= json_encode(base_url()) ?>, csrf: <?= json_encode(\App\Core\Csrf::token()) ?> };</script>

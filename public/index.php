<?php
/**
 * Front Controller: TODAS las peticiones entran por aquí.
 * Ejemplo de URL: index.php?r=admin/preguntas
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

require BASE_PATH . '/app/Core/Autoload.php';

\App\Core\App::iniciar();

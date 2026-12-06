<?php
/**
 * Autocarga de clases estilo PSR-4: App\Models\Tema -> app/Models/Tema.php
 */
spl_autoload_register(function (string $clase): void {
    $prefijo = 'App\\';
    if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) {
        return;
    }
    $relativa = substr($clase, strlen($prefijo));
    $archivo  = BASE_PATH . '/app/' . str_replace('\\', '/', $relativa) . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

require BASE_PATH . '/app/Core/helpers.php';

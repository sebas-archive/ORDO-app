<?php
// Router para el servidor de desarrollo PHP

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Si el archivo existe en public/, servirlo directamente (CSS, JS)
if ($path !== '/' && file_exists(__DIR__ . $path)) {
    return false;
}

// Pasar la ruta como parámetro y delegar al front controller
$_GET['url'] = trim($path, '/');
require __DIR__ . '/index.php';

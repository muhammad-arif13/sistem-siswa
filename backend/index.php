<?php
// Hapus semua pesan debug biar tampilan bersih
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../init.php';

// Ambil URL route (default: dashboard)
$uri = $_GET['url'] ?? '';
$uri = trim($uri, '/');

// Panggil route sesuai mapping
$routes = require __DIR__ . '/config/routes.php';
$target = $routes[$uri] ?? $routes[''] ?? null;

if (!$target) {
    die("404 - Route tidak ditemukan");
}

list($controllerName, $method) = explode('@', $target);
$controllerFile = __DIR__ . "/controllers/{$controllerName}.php";

if (!file_exists($controllerFile)) {
    die("404 - Controller tidak ditemukan: $controllerFile");
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    die("404 - Method '$method' tidak ditemukan di $controllerName");
}

// Jalankan controller
$controller->$method();
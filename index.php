<?php

declare(strict_types=1);

session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\AlatTulisController;
use App\Controllers\InfoController;
use App\Core\Router;

$router = new Router();
$alatTulisController = new AlatTulisController();
$infoController = new InfoController();

// Route GET
$router->get('/', static fn() => $alatTulisController->index());
$router->get('/about', static fn() => $infoController->about());

// Route POST untuk proses form
$router->post('/alat-tulis/store', static fn() => $alatTulisController->store());
$router->post('/alat-tulis/update', static fn() => $alatTulisController->update());
$router->post('/alat-tulis/delete', static fn() => $alatTulisController->delete());

$routeParam = isset($_GET['route']) ? (string) $_GET['route'] : '/';
$router->dispatch((string) $_SERVER['REQUEST_METHOD'], $routeParam);

<?php

declare(strict_types=1);

use App\Controllers\InfoController;
use App\Controllers\ItemController;
use App\Core\Router;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$router = new Router();

// Rute GET
$router->get('/', [ItemController::class, 'index']);
$router->get('/items/create', [ItemController::class, 'createForm']);
$router->get('/items/edit', [ItemController::class, 'editForm']);
$router->get('/about', [InfoController::class, 'about']);

// Rute POST untuk proses form CRUD
$router->post('/items/store', [ItemController::class, 'store']);
$router->post('/items/update', [ItemController::class, 'update']);
$router->post('/items/delete', [ItemController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');

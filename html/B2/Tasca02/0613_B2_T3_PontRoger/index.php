<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';

$router = new Router();

// Rutes de la pàgina principal
$router->get('/', [HomeController::class, 'index']);

// Rutes del CRUD de tasques (fixes abans que dinàmiques)
$router->get('/tasques', [TaskController::class, 'index']);
$router->get('/tasques/create', [TaskController::class, 'create']);
$router->post('/tasques', [TaskController::class, 'store']);

$router->get('/tasques/{id}/edit', [TaskController::class, 'edit']);
$router->post('/tasques/{id}', [TaskController::class, 'update']);
$router->post('/tasques/{id}/delete', [TaskController::class, 'delete']);

$router->dispatch();

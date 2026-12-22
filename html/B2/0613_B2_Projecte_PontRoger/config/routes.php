<?php

$router->addRoute('GET', '/', HomeController::class, 'index');
$router->addRoute('POST', '/posts', PostController::class, 'index');

$router->addRoute('POST', '/my-posts', PostController::class, 'myPosts', [AuthMiddleware::class]);

?>
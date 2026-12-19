<?php
require_once __DIR__ . "/core/autoload.php";
require_once __DIR__ . "/core/Router.php";


$router = new Router();

$router->get('/login', [
    LoginController::class,
    'showLogin'
]);

$router->post('/login', [
    LoginController::class,
    'login'
]);

$router->dispatch();

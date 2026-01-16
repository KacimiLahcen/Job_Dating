<?php

use App\Controllers\AuthController;
use App\Core\Router;

include __DIR__ . '/../vendor/autoload.php';

$router = new Router();

$router->get("/user/{id}/{user}", function ($id, $user) {
    include __DIR__ . '../views/user.php';
});

$router->get("/login", [AuthController::class, "login"]);
$router->post("/login", [AuthController::class, "handleLogin"]);


$router->get("/404", function () {
    echo "404 - Page not found";
});
$router->post("/add", function () {
    print_r($_POST);
});



$router->dispatch();

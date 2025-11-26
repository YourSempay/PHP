<?php

use App\Controllers\FrontController;
use App\Models\Article;
use App\Views\FrontView;

require '../vendor/autoload.php';  // composer autoload PSR-4

/* whoops — это платформа обработки ошибок для PHP.
* «Из коробки» он предоставляет красивый интерфейс ошибок,
* который помогает вам отлаживать ваши веб-проекты,
* но по сути это простая, но мощная многоуровневая система обработки ошибок.
*/
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();
// -----------------
$config = require '../config/settings.php';


// создаём экземпляры классов
$loader = new \Twig\Loader\FilesystemLoader(TEMPLATES_PATH);
$twig = new \Twig\Environment($loader, []);


$router   = require (ROOT_PATH.'/app/bootstrap.php');

$request = Laminas\Diactoros\ServerRequestFactory::fromGlobals(
    $_SERVER, $_GET, $_POST, $_COOKIE, $_FILES
);

$router->map('GET', '/', 'App\Controllers\FrontController::index');
$router->get('/post/{id}', 'App\Controllers\FrontController::showPost');


$response = $router->dispatch($request);

// send the response to the browser
(new Laminas\HttpHandlerRunner\Emitter\SapiEmitter)->emit($response);
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Pokedex\Core\Router;

$router = new Router();

require_once __DIR__ . '/../app/Routes/Web.php';

$router->run();
<?php

use Pokedex\Controllers\PokemonController;

$router->get('/', [PokemonController::class, 'index']);
$router->get('/pokemon/{id}', [PokemonController::class, 'show']);
// $router->get('/type/{id}', [PokemonController::class, 'byType']);
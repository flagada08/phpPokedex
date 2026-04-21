<?php

use Pokedex\Controllers\PokemonController;

$router->get('/', [PokemonController::class, 'index'], 'home');
$router->get('/pokemon/{id}', [PokemonController::class, 'show'], 'pokemon.show');
$router->get('/type/{id}', [PokemonController::class, 'byType'], 'type.show');

use Pokedex\Controllers\TypeController;

$router->get('/types', [TypeController::class, 'index'], 'types');
$router->get('/type/{id}', [TypeController::class, 'show'], 'type.show');

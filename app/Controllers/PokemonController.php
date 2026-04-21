<?php

namespace Pokedex\Controllers;

use Pokedex\Services\PokemonService;
use Pokedex\Core\Router;
use Pokedex\Core\View;

class PokemonController
{

    private PokemonService $service;
    private Router $router;

    public function __construct()
    {
        $this->service = new PokemonService();
        $this->router = new Router();
    }

    public function index()
    {
        $pokemons = $this->service->list();

        View::render('pokemon/list', [
            'pokemons' => $pokemons
        ]);
    }

    public function show($id)
    {
        $data = $this->service->getPokemonDetail($id);

        View::render('pokemon/detail', [
            'pokemon' => $data['pokemon'],
            'types' => $data['types']
        ]);
    }

    public function byType($id)
    {
        $pokemons = $this->service->getByType($id);
        $router = $this->router;
        $baseUri = '';
        require __DIR__ . '/../../views/type/list.php';
    }
}

<?php

namespace Pokedex\Controllers;

use Pokedex\Services\PokemonService;
use Pokedex\Core\View;

class PokemonController
{

    private PokemonService $service;

    public function __construct()
    {
        $this->service = new PokemonService();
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

        View::render('type/list', [
            'pokemons' => $pokemons
        ]);
    }
}

<?php

namespace Pokedex\Controllers;

use Pokedex\Services\TypeService;
use Pokedex\Core\View;

class TypeController
{

  private TypeService $service;

  public function __construct()
  {
    $this->service = new TypeService();
  }

  public function index()
  {
    $types = $this->service->getAllTypes();

    View::render('type/index', [
      'types' => $types
    ]);
  }

  public function show($id)
  {
    $pokemons = $this->service->getPokemonsByType($id);

    View::render('type/list', [
      'pokemons' => $pokemons,
      'typeId' => $id
    ]);
  }
}

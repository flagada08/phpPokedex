<?php

namespace Pokedex\Services;

use Pokedex\Repositories\PokemonRepository;
use Pokedex\Repositories\TypeRepository;

class TypeService
{
    public function __construct(
        private TypeRepository $typeRepo = new TypeRepository(),
        private PokemonRepository $pokemonRepo = new PokemonRepository()
    ) {}

    public function getAllTypes()
    {
        return $this->typeRepo->findAll();
    }

    public function getPokemonsByType($typeId)
    {
        return $this->pokemonRepo->findByType($typeId);
    }
}
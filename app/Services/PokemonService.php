<?php

namespace Pokedex\Services;

use Pokedex\Repositories\PokemonRepository;
use Pokedex\Repositories\TypeRepository;

class PokemonService {

    private PokemonRepository $pokemonRepo;
    private TypeRepository $typeRepo;

    public function __construct() {
        $this->pokemonRepo = new PokemonRepository();
        $this->typeRepo = new TypeRepository();
    }

    public function list() {
        return $this->pokemonRepo->findAll();
    }

    public function getPokemonDetail($id) {

        $pokemon = $this->pokemonRepo->findById($id);

        return [
            'pokemon' => $pokemon,
            'types' => $this->typeRepo->findByPokemon($pokemon->getNumero())
        ];
    }

    public function getByType($typeId) {
        return $this->pokemonRepo->findByType($typeId);
    }
}
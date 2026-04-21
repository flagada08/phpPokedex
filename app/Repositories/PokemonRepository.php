<?php

namespace Pokedex\Repositories;

use PDO;
use Pokedex\Core\Database;
use Pokedex\Models\Pokemon;

class PokemonRepository {

    public function findAll() {
        $sql = "SELECT * FROM pokedex.pokemon";
        $stmt = Database::getPDO()->query($sql);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Pokemon::class);
    }

    public function findById($id) {
        $sql = "SELECT * FROM pokedex.pokemon WHERE id = :id";
        $stmt = Database::getPDO()->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetchObject(Pokemon::class);
    }

    public function findByType($typeId) {
        $sql = "
            SELECT p.*
            FROM pokedex.pokemon p
            JOIN pokedex.pokemon_type pt 
                ON p.numero = pt.pokemon_numero
            WHERE pt.type_id = :type
        ";

        $stmt = Database::getPDO()->prepare($sql);
        $stmt->execute(['type' => $typeId]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Pokemon::class);
    }
}
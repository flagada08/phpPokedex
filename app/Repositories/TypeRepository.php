<?php

namespace Pokedex\Repositories;

use PDO;
use Pokedex\Core\Database;
use Pokedex\Models\Type;

class TypeRepository {

    public function findAll() {
        $sql = "SELECT * FROM pokedex.type";
        $stmt = Database::getPDO()->query($sql);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Type::class);
    }

    public function findByPokemon($numero) {
        $sql = "
            SELECT t.id, t.name, t.color
            FROM pokedex.type t
            JOIN pokedex.pokemon_type pt 
                ON t.id = pt.type_id
            WHERE pt.pokemon_numero = :numero
        ";

        $stmt = Database::getPDO()->prepare($sql);
        $stmt->execute(['numero' => $numero]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Type::class);
    }
}
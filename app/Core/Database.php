<?php

namespace Pokedex\Core;

use PDO;

class Database {

    private static ?PDO $pdo = null;

    public static function getPDO(): PDO {

        if (self::$pdo === null) {

            self::$pdo = new PDO(
                "mysql:host=localhost;dbname=pokedex;charset=utf8",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
                ]
            );
        }

        return self::$pdo;
    }
}
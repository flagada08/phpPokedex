<?php

namespace Pokedex\Core;

class View {

    public static function render(string $view, array $data = [])
    {
        extract($data);

        // variables globales pour toutes les vues
        $baseUri = '';
        
        require __DIR__ . '/../../views/elements/header.php';
        require __DIR__ . "/../../views/$view.php";
        require __DIR__ . '/../../views/elements/footer.php';
    }
}
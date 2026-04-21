<?php

namespace Pokedex\Core;

class View
{
    public static function render(string $view, array $data = [])
    {
        extract($data);

        $baseUri = $_SERVER['BASE_URI'] ?? '';

        global $router;

        require __DIR__ . '/../../views/elements/header.php';
        require __DIR__ . "/../../views/$view.php";
        require __DIR__ . '/../../views/elements/footer.php';
    }
}

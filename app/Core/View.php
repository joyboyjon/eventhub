<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Afiseaza un view in interiorul layout-ului comun (header + footer).
 */
class View
{
    public static function render(string $view, array $data = []): void
    {
        // Cheile din $data devin variabile in view: ['title' => 'X'] => $title
        extract($data, EXTR_SKIP);

        $currentUser = Session::user();
        $flash = Session::pullFlash();

        require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout/footer.php';
    }
}
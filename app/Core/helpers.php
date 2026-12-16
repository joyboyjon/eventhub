<?php

declare(strict_types=1);

use App\Core\Session;

/**
 * Escape pentru afisare in HTML (protectie XSS). Se foloseste la ORICE data afisata.
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Construieste un link intern: url('events', 'show', ['id' => 3]).
 */
function url(string $controller, string $action = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $controller, 'action' => $action], $params);

    return 'index.php?' . http_build_query($query);
}

/**
 * Campul ascuns cu token-ul CSRF, pus in fiecare formular POST.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Session::csrfToken()) . '">';
}

/**
 * Mesajul de eroare al unui camp de formular, daca exista.
 */
function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<p class="field-error">' . e($errors[$field]) . '</p>';
}

function role_label(string $role): string
{
    return match ($role) {
        'admin' => 'Administrator',
        'organizer' => 'Organizator',
        default => 'Participant',
    };
}
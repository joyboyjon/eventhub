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


/**
 * Data in format romanesc: 24.12.2026, 19:30
 */
function format_date(string $dateTime): string
{
    return date('d.m.Y, H:i', strtotime($dateTime));
}

function format_price(string|float $price): string
{
    if ((float) $price === 0.0) {
        return 'Gratuit';
    }

    return number_format((float) $price, 2, ',', '.') . ' lei';
}

function status_label(string $status): string
{
    return match ($status) {
        'approved' => 'Aprobat',
        'rejected' => 'Respins',
        default => 'În așteptare',
    };
}

/**
 * Cate locuri mai sunt libere la un eveniment.
 */
function seats_left(array $event): int
{
    return max(0, (int) $event['capacity'] - (int) $event['tickets_sold']);
}


/**
 * Starea unui bilet pentru afisare: active, cancelled sau past (evenimentul a trecut).
 */
function ticket_state(array $ticket): string
{
    if ($ticket['status'] === 'cancelled') {
        return 'cancelled';
    }

    return strtotime($ticket['event_date']) < time() ? 'past' : 'active';
}

function ticket_state_label(string $state): string
{
    return match ($state) {
        'cancelled' => 'Anulat',
        'past' => 'Încheiat',
        default => 'Activ',
    };
}
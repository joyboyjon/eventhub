<?php

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;

/**
 * Clasa de baza pentru toate controllerele.
 * Verifica automat token-ul CSRF la orice cerere POST.
 */
abstract class Controller
{
    public function __construct()
    {
        if ($this->isPost()) {
            $this->verifyCsrfToken();
        }
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function render(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function redirect(string $controller, string $action = 'index', array $params = []): never
    {
        header('Location: ' . url($controller, $action, $params));
        exit;
    }

    /**
     * Valoarea unui camp trimis prin POST, mereu ca string.
     */
    protected function input(string $key, bool $trim = true): string
    {
        $value = $_POST[$key] ?? '';

        if (!is_string($value)) {
            return '';
        }

        return $trim ? trim($value) : $value;
    }

        /**
     * Un numar intreg din URL (ex: ?id=5). Returneaza 0 daca lipseste sau e invalid.
     */
    protected function queryInt(string $key): int
    {
        $value = $_GET[$key] ?? '';

        return is_string($value) && ctype_digit($value) ? (int) $value : 0;
    }

    protected function requireLogin(): array
    {
        $user = Session::user();

        if ($user === null) {
            Session::flash('error', 'Trebuie să fii autentificat pentru a accesa această pagină.');
            $this->redirect('auth', 'login');
        }

        return $user;
    }

    protected function requireRole(string ...$roles): array
    {
        $user = $this->requireLogin();

        if (!in_array($user['role'], $roles, true)) {
            throw new ForbiddenException();
        }

        return $user;
    }

    protected function requireGuest(): void
    {
        if (Session::user() !== null) {
            $this->redirect('home');
        }
    }

    /**
     * Actiunile care modifica date accepta doar POST.
     */
    protected function requirePost(): void
    {
        if (!$this->isPost()) {
            throw new NotFoundException();
        }
    }

    private function verifyCsrfToken(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) || !Session::isValidCsrfToken($token)) {
            throw new ForbiddenException('Cererea nu a putut fi verificată. Reîncarcă pagina și încearcă din nou.');
        }
    }
}
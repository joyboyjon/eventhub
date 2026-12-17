<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\EventController;
use App\Controllers\HomeController;
use App\Controllers\TicketController;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use PDOException;

/**
 * Alege controllerul si actiunea din URL si trateaza erorile.
 * Exemplu: index.php?controller=auth&action=login => AuthController::login()
 */
class Router
{
    private const CONTROLLERS = [
        'home' => HomeController::class,
        'auth' => AuthController::class,
        'events' => EventController::class,
        'admin' => AdminController::class,
        'tickets' => TicketController::class,
    ];

    public function dispatch(string $controllerName, string $actionName): void
    {
        try {
            $this->runAction($controllerName, $actionName);
        } catch (NotFoundException $e) {
            $this->renderError(404, $e->getMessage());
        } catch (ForbiddenException $e) {
            $this->renderError(403, $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->renderError(500, 'A apărut o problemă la baza de date. Încearcă din nou mai târziu.');
        }
    }

    private function runAction(string $controllerName, string $actionName): void
    {
        $controllerClass = self::CONTROLLERS[$controllerName] ?? null;

        // Actiunea trebuie sa fie un nume simplu (ex: "login"), nu "__construct"
        if ($controllerClass === null || !preg_match('/^[a-z][a-zA-Z]*$/', $actionName)) {
            throw new NotFoundException();
        }

        $controller = new $controllerClass();

        // is_callable respecta vizibilitatea: metodele protected/private nu pot fi apelate din URL
        if (!is_callable([$controller, $actionName])) {
            throw new NotFoundException();
        }

        $controller->$actionName();
    }

    private function renderError(int $code, string $message): void
    {
        http_response_code($code);
        View::render('errors/error', [
            'title' => 'Eroare ' . $code,
            'code' => $code,
            'message' => $message,
        ]);
    }
}
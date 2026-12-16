<?php

declare(strict_types=1);

/*
 * Punctul unic de intrare in aplicatie: toate cererile trec prin acest fisier.
 */

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Session;

Session::start();

$controller = is_string($_GET['controller'] ?? null) ? $_GET['controller'] : 'home';
$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'index';

(new Router())->dispatch($controller, $action);
<?php

declare(strict_types=1);

/*
 * Punctul unic de intrare in aplicatie: toate cererile trec prin acest fisier.
 */

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Session;

$config = require __DIR__ . '/../app/config.php';

// Antete de securitate: pagina nu poate fi afisata intr-un iframe pe alt site (clickjacking),
// iar browserul nu ghiceste singur tipul fisierelor primite.
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

Session::start();

$controller = is_string($_GET['controller'] ?? null) ? $_GET['controller'] : 'home';
$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'index';

(new Router($config['debug']))->dispatch($controller, $action);
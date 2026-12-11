<?php

declare(strict_types=1);

use App\Database;
use App\Repository\SongRepository;

require_once dirname(__DIR__) . '/src/controllers/DefaultController.php';
require_once dirname(__DIR__) . '/src/controllers/SongController.php';
require_once dirname(__DIR__) . '/src/controllers/PageController.php';
require_once dirname(__DIR__) . '/src/controllers/SecurityController.php';
require_once dirname(__DIR__) . '/src/Database.php';
require_once dirname(__DIR__) . '/src/models/Song.php';
require_once dirname(__DIR__) . '/src/repositories/SongRepository.php';
require_once dirname(__DIR__) . '/Routing.php';

$routing = new Routing();
$songControllerFactory = static function (): SongController {
    $config = require dirname(__DIR__) . '/config.php';
    $database = (new Database($config))->connect();

    return new SongController(new SongRepository($database));
};

// TU BĘDZIEMY DEFINIOWAĆ WSZYSTKIE TRASY WYSTĘPUJĄCE W NASZYM PROJEKCIE
$routing->get('/login', PageController::class, 'login');
$routing->get('/songs', $songControllerFactory, 'index');
$routing->get('/song/{id}', $songControllerFactory, 'show');
$routing->get('/upload', PageController::class, 'upload');
$routing->get('/profile', PageController::class, 'profile');
$routing->get('/admin', PageController::class, 'admin');
$routing->get('/404', DefaultController::class, 'notFound');
$routing->get('/', DefaultController::class, 'index');
$routing->post('/login', SecurityController::class, 'login');

try {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    if (
        $_SERVER['REQUEST_METHOD'] === 'GET'
        && preg_match('~^/song/([^/]+)$~', $path, $matches) === 1
        && (!ctype_digit($matches[1]) || (int) $matches[1] <= 0)
    ) {
        (new DefaultController())->badRequest();
        return;
    }

    $routeFound = $routing->dispatch(
        $_SERVER['REQUEST_METHOD'],
        $_SERVER['REQUEST_URI'],
    );
} catch (\RuntimeException $exception) {
    (new DefaultController())->serverError($exception);
    return;
}

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}
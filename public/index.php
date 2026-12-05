<?php
declare(strict_types=1);

/** Front controller : l'unique point d'entrée de l'application. */
define('ROOT', dirname(__DIR__));

// Chargement du fichier .env (s'il existe)
if (is_file(ROOT . '/.env')) {
    foreach (parse_ini_file(ROOT . '/.env', false, INI_SCANNER_RAW) as $k => $v) {
        putenv("$k=$v");
    }
}
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');
ini_set('log_errors', '1');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

require ROOT . '/core/helpers.php';
require ROOT . '/config/database.php';

// Autoload : charge la classe depuis core/, models/ ou controllers/
spl_autoload_register(static function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        if (is_file($file = ROOT . "/$dir/$class.php")) {
            require $file;
            return;
        }
    }
});

$route = isset($_GET['r']) && is_string($_GET['r']) ? trim($_GET['r'], '/') : '';

try {
    $router = require ROOT . '/routes/web.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'], $route);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo str_starts_with($route, 'api/')
        ? json_encode(['error' => 'Erreur serveur'])
        : 'Une erreur est survenue.' . (getenv('APP_DEBUG') === '1' ? ' ' . e($e->getMessage()) : '');
}

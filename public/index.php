<?php


require __DIR__ . '/../vendor/autoload.php';


// Load env
$dotenv = __DIR__ . '/../.env';
if (file_exists($dotenv)) {
    $lines = file($dotenv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$key, $val] = array_map('trim', explode('=', $line, 2) + [null, null]);
        if ($key) putenv("$key=$val");
    }
}


use App\Core\Router;


require __DIR__ . '/../app/bootstrap.php';


$router = new Router();


// API routes
$router->get('/api/posts', [App\Controllers\PostController::class, 'index']);
$router->get('/api/posts/show', [App\Controllers\PostController::class, 'show']);
$router->post('/api/posts', [App\Controllers\PostController::class, 'store']);

$router->get('/api/users', [App\Controllers\UserController::class, 'index']);
$router->post('/api/users', [App\Controllers\UserController::class, 'store']);


$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

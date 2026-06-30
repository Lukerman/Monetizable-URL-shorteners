<?php
session_start();

// Basic autoloading for custom MVC
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $file = __DIR__ . '/../' . ltrim($class, '/') . '.php';
    // adjust path for app/
    if (strpos($class, 'App/') === 0) {
        $file = __DIR__ . '/../app/' . substr($class, 4) . '.php';
    } elseif (strpos($class, 'Core/') === 0) {
        $file = __DIR__ . '/../core/' . substr($class, 5) . '.php';
    }

    if (file_exists($file)) {
        require_once $file;
    }
});

// Check if installed
if (!file_exists(__DIR__ . '/../config/database.php')) {
    header("Location: install.php");
    exit;
}

// Handle "Remember Me"
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $userModel = new \App\Models\UserModel();
    $user = $userModel->findByRememberToken($_COOKIE['remember_me']);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
    }
}

$router = new Core\Router();

// Load Routes
require_once __DIR__ . '/../routes/web.php';

// Dispatch
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['url'] ?? '/';
$uri = '/' . ltrim($uri, '/');

$router->dispatch($method, $uri);

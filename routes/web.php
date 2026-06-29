<?php

use Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;

/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);

// Auth Routes
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Admin Routes
$router->get('/admin/settings', [\App\Controllers\AdminController::class, 'settings']);
$router->post('/admin/settings', [\App\Controllers\AdminController::class, 'saveSettings']);
$router->get('/admin/users', [\App\Controllers\AdminController::class, 'users']);

$router->get('/dashboard', [\App\Controllers\LinkController::class, 'dashboard']);
$router->get('/analytics/{alias}', [\App\Controllers\AnalyticsController::class, 'show']);

// Bio Pages
$router->get('/bio-pages', [\App\Controllers\BioController::class, 'index']);
$router->post('/bio-pages/create', [\App\Controllers\BioController::class, 'create']);

// QR Codes
$router->get('/qr-codes', [\App\Controllers\QRController::class, 'index']);
$router->post('/qr-codes/generate', [\App\Controllers\QRController::class, 'generate']);

// API Endpoints
$router->post('/api/v1/shorten', [\App\Controllers\LinkController::class, 'shorten']);

// Redirect Engine - MUST BE LAST
$router->get('/bio-{alias}', [\App\Controllers\BioController::class, 'show']);
$router->get('/{alias}', [\App\Controllers\LinkController::class, 'redirectEngine']);

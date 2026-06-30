<?php

use Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;

/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);

// Billing & Subscriptions
$router->get('/pricing', [\App\Controllers\PlanController::class, 'pricing']);
$router->get('/checkout/{id}', [\App\Controllers\PlanController::class, 'checkout']);
$router->post('/checkout/process', [\App\Controllers\PlanController::class, 'processCheckout']);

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
$router->get('/bio-pages/edit/{alias}', [\App\Controllers\BioController::class, 'edit']);
$router->post('/bio-pages/edit/{alias}', [\App\Controllers\BioController::class, 'update']);

// QR Codes
$router->get('/qr-codes', [\App\Controllers\QRController::class, 'index']);
$router->post('/qr-codes/generate', [\App\Controllers\QRController::class, 'generate']);

// Financials
$router->get('/financial', [\App\Controllers\FinancialController::class, 'index']);
$router->post('/financial/withdraw', [\App\Controllers\FinancialController::class, 'requestWithdrawal']);

// Domains
$router->get('/domains', [\App\Controllers\DomainController::class, 'index']);
$router->post('/domains/add', [\App\Controllers\DomainController::class, 'add']);
$router->post('/domains/verify/{id}', [\App\Controllers\DomainController::class, 'verify']);

// API Endpoints
$router->get('/api-docs', [\App\Controllers\DeveloperController::class, 'apiDocs']);

$router->post('/api/v1/shorten', [\App\Controllers\LinkController::class, 'shorten']);
$router->post('/api/v1/ai-generate', [\App\Controllers\AIController::class, 'generate']);

// Redirect Engine - MUST BE LAST
$router->get('/bio-{alias}', [\App\Controllers\BioController::class, 'show']);
$router->get('/{alias}', [\App\Controllers\LinkController::class, 'redirectEngine']);

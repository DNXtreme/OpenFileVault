<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Helpers\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\FileController;
use App\Controllers\ShareController;
use App\Controllers\SettingsController;
use App\Controllers\AdminController;
use App\Controllers\PagesController;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/files', [FileController::class, 'index']);
$router->post('/upload', [FileController::class, 'upload']);
$router->post('/file/{id}/delete', [FileController::class, 'delete']);
$router->get('/file/{id}/download', [FileController::class, 'download']);

$router->post('/file/{id}/share', [ShareController::class, 'create']);
$router->post('/share/{id}/delete', [ShareController::class, 'delete']);
$router->get('/s/{token}', [ShareController::class, 'download']);
$router->post('/s/{token}', [ShareController::class, 'download']);
$router->get('/file/{id}/shares', [ShareController::class, 'list']);

$router->get('/settings', [SettingsController::class, 'index']);
$router->post('/settings/profile', [SettingsController::class, 'updateProfile']);
$router->post('/settings/password', [SettingsController::class, 'updatePassword']);
$router->post('/settings/theme', [SettingsController::class, 'updateTheme']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/files', [AdminController::class, 'files']);
$router->get('/admin/shares', [AdminController::class, 'shares']);
$router->get('/admin/audit', [AdminController::class, 'audit']);
$router->get('/admin/settings', [AdminController::class, 'settings']);
$router->post('/admin/user/update', [AdminController::class, 'updateUser']);
$router->post('/admin/file/delete', [AdminController::class, 'deleteFile']);
$router->post('/admin/share/disable', [AdminController::class, 'disableShare']);
$router->post('/admin/settings/update', [AdminController::class, 'updateSettings']);
$router->get('/admin/file/download', [AdminController::class, 'downloadFile']);

$router->get('/license', [PagesController::class, 'license']);
$router->get('/security', [PagesController::class, 'security']);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);

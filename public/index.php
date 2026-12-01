<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

use App\Controllers\{ApiController, AuthController, CustomerController, DashboardController, RepairJobController, UserController, VehicleController};

$routes = [
    'login'           => [AuthController::class, 'login'],
    'register'        => [AuthController::class, 'register'],
    'logout'          => [AuthController::class, 'logout'],
    'dashboard'       => [DashboardController::class, 'index'],
    'customers'       => [CustomerController::class, 'index'],
    'customer-form'   => [CustomerController::class, 'form'],
    'customer-save'   => [CustomerController::class, 'save'],
    'customer-delete' => [CustomerController::class, 'delete'],
    'vehicles'        => [VehicleController::class, 'index'],
    'vehicle-form'    => [VehicleController::class, 'form'],
    'vehicle-save'    => [VehicleController::class, 'save'],
    'vehicle-delete'  => [VehicleController::class, 'delete'],
    'jobs'            => [RepairJobController::class, 'index'],
    'job-form'        => [RepairJobController::class, 'form'],
    'job-save'        => [RepairJobController::class, 'save'],
    'job-delete'      => [RepairJobController::class, 'delete'],
    'users'           => [UserController::class, 'index'],
    'user-form'       => [UserController::class, 'form'],
    'user-save'       => [UserController::class, 'save'],
    'user-delete'     => [UserController::class, 'delete'],
    'api-vehicles'    => [ApiController::class, 'vehicles'],
];

$route = $_GET['route'] ?? (App\Support\Auth::check() ? 'dashboard' : 'login');
if (!is_string($route) || !isset($routes[$route])) {
    http_response_code(404);
    App\Support\View::render('errors/404', ['title' => 'Not found']);
    exit;
}
[$class, $method] = $routes[$route];
(new $class())->$method();

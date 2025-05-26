<?php

declare(strict_types = 1);

use App\Core\App;
use App\Core\Config;
use App\Controllers\HomeController;
use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

// Environment Variables: Dotenv loads .env variables into $_ENV.
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Defines paths for storage and views.
define('STORAGE_PATH', __DIR__ . '/../storage');
define('VIEW_PATH', __DIR__ . '/../views');

// Router Setup
$router = (new Router())
        ->get('/', [HomeController::class, 'index'])
        ->get('/transactions', [HomeController::class, 'showTransactions'])
        ->post('/upload', [HomeController::class, 'uploadTransactionsFile']);
    

// Initialize the app and run the request.
$mainApp = (new App($router, ['uri' => $_SERVER['REQUEST_URI'], 'method' => $_SERVER['REQUEST_METHOD']], new Config($_ENV)))
         ->run();


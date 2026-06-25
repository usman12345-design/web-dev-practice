<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

DEFINE('VIEW_PATH', __DIR__ . '/../Views');
DEFINE('STORAGE_PATH', __DIR__ . '/../storage/');
$container = new App\Container;
$Routers = new App\router($container);

$Routers
    ->get('/', [App\Controllers\HomeController::class, 'index'])
    ->get('/upload', [App\Controllers\InvoiceController::class, 'upload'])
    ->post('/handleUpload', [App\Controllers\InvoiceController::class, 'handleUpload'])
    ->get('/download', [App\Controllers\InvoiceController::class, 'download'])
    ->get('/invoice', [App\Controllers\InvoiceController::class, 'index'])
    ->get('/invoice/create', [App\Controllers\InvoiceController::class, 'create'])
    ->post('/invoice/create', [App\Controllers\InvoiceController::class, 'store']);

(new App\myApp(
    $container,
    $Routers,
    ['uri' => $_SERVER['REQUEST_URI'], 'req' => $_SERVER['REQUEST_METHOD']],
    new App\Config($_ENV)
))->run();



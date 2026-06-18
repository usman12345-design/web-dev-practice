<?php
require_once __DIR__ . '/../vendor/autoload.php';
DEFINE('VIEW_PATH', __DIR__ . '/../Views');
$Routers = new App\router();

$Routers
    ->get('/', [App\Controllers\HomeController::class, 'index'])
    ->get('/invoice', [App\Controllers\InvoiceController::class, 'index'])
    ->get('/invoice/create', [App\Controllers\InvoiceController::class, 'create'])
    ->post('/invoice/create', [App\Controllers\InvoiceController::class, 'store']);

echo $Routers->resolve($_SERVER['REQUEST_URI'], strtolower($_SERVER['REQUEST_METHOD']));
<?php
require_once __DIR__ . '/../vendor/autoload.php';
DEFINE('VIEW_PATH', __DIR__ . '/../Views');
DEFINE('STORAGE_PATH', __DIR__ . '/../storage/');
try {
    $Routers = new App\router();

    $Routers
        ->get('/', [App\Controllers\HomeController::class, 'index'])
        ->get('/upload', [App\Controllers\HomeController::class, 'upload'])
        ->post('/handleUpload', [App\Controllers\HomeController::class, 'handleUpload'])
        ->get('/download', [App\Controllers\HomeController::class, 'download'])
        ->get('/invoice', [App\Controllers\InvoiceController::class, 'index'])
        ->get('/invoice/create', [App\Controllers\InvoiceController::class, 'create'])
        ->post('/invoice/create', [App\Controllers\InvoiceController::class, 'store']);

    echo $Routers->resolve($_SERVER['REQUEST_URI'], strtolower($_SERVER['REQUEST_METHOD']));
} catch (App\Exceptions\RouteNotFoundException $e) {
    //header("HTTP/1.0 404 Not Found");
    http_response_code(404);
    echo App\View::make('Errors/404')->render();
}
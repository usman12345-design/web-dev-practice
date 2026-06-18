<?php
require_once __DIR__ . '/../vendor/autoload.php';

$Router = new App\router();

$Router->get('/', [App\Classes\Home::class, 'index']);
$Router->get('/invoice', [App\Classes\Invoice::class, 'index']);
$Router->get('/invoice/create', [App\Classes\Invoice::class, 'create']);

$Router->post('/invoice/create', [App\Classes\Invoice::class, 'store']);

echo $Router->resolve($_SERVER['REQUEST_URI'], strtolower($_SERVER['REQUEST_METHOD']));
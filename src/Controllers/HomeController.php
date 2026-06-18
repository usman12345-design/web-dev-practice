<?php
namespace App\Controllers;
use App\View;
class HomeController
{
    public function index(): View
    {
        return View::make('index', ['title' => 'Home Page']);
        //automaticaly triger render method by __toString() by adding 
        // echo before return in resolve method in router.php
    }
}

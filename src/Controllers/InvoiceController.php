<?php
namespace App\Controllers;
use App\View;

class InvoiceController
{
    public function index()
    {
        return View::make('Invoice/index')->render();
        ;
    }

    public function create()
    {
        return View::make('Invoice/create')->render();
        ;
    }

    public function store()
    {
        return 'Store Invoice Amount is:' . $_POST['amount'];
    }
}

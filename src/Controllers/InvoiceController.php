<?php
namespace App\Controllers;
use App\View;

class InvoiceController
{
    public function index()
    {
        return View::make('Invoice/index')->render(true);
        ;
    }

    public function create()
    {
        return View::make('Invoice/create')->render(true);
        ;
    }

    public function store()
    {
        return 'Store Invoice Amount is:' . $_POST['amount'];
    }
}

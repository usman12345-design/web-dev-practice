<?php
namespace App\Controllers;
use App\View;
use App\myApp;
use App\Modals\User;
use App\Modals\Invoice;
use App\Modals\signUp;
class HomeController
{
    public function index(): View
    {
        $name = "lu";
        $email = "kuu@gmail.com";
        $amount = 400;

        $userModel = new User();
        $invoiceModel = new Invoice();

        $Invoice_id = (new signUp($userModel, $invoiceModel))->registor(
            [
                'email' => $email,
                'name' => $name
            ],
            ['amount' => $amount]
        );

        return View::make('index', [
            'title' => 'Home Page',
            'invoice' => $invoiceModel->find($Invoice_id)
        ]);
        //automaticaly triger render method by __toString() by adding 
        // echo before return in resolve method in router.php
    }


}
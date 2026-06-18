<?php
namespace App\Classes;

class Invoice
{
    public function index()
    {
        return 'Invoice Index';
    }

    public function create()
    {
        return '
        <form action="/invoice/create" method="post">
                <label for="amount">Amount</label>
                <input type="text" name="amount" id="amount" />
                <button type="submit">Submit</button>
            </form>';
    }

    public function store()
    {
        return 'Store Invoice Amount is:' . $_POST['amount'];
    }
}

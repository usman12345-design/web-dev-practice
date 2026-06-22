<?php
namespace App\Modals;
use App\myApp;
use App\Modal;

class Invoice extends Modal
{
    public function create($amount, $User_id)
    {
        $db = myApp::DB();
        $newInvoice = $this->db->prepare("INSERT INTO invoices ( amount,user_id)
             VALUES (:amount, :user_id)");


        $newInvoice->execute([
            'amount' => $amount,
            'user_id' => $User_id
        ]);
        return (int) $this->db->lastInsertId();
    }
    public function find($Invoice_id)
    {
        $newInvoice = $this->db->prepare("SELECT invoices.id AS invoice_id, amount, users.user_id, full_name 
            FROM invoices INNER JOIN users ON invoices.user_id = users.user_id
            WHERE invoices.id= :id");

        $newInvoice->execute([
            'id' => $Invoice_id
        ]);

        $invoiceData = $newInvoice->fetch();
        return $invoiceData;

    }
}
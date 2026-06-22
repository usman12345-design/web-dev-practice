<?php
namespace App\Controllers;
use App\View;
class HomeController
{
    public function index(): View
    {
        try {
            $db_name = "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_DATABASE'];
            $db = new \PDO($db_name, $_ENV['DB_USER'], $_ENV['DB_PASS'], [
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), $e->getCode());
        }
        $name = "ua1";
        $email = "ua@gmail.com";
        $amount = 2500;
        try {
            $db->beginTransaction();
            $newUser = $db->prepare("INSERT INTO users (full_name, email, is_active, created_at)
             VALUES (:name, :email, 1, NOW())");

            $newInvoice = $db->prepare("INSERT INTO invoices ( amount,user_id)
             VALUES (:amount, :user_id)");

            $newUser->execute([
                'name' => $name,
                'email' => $email
            ]);

            $id = (int) $db->lastInsertId();
            $newInvoice->execute([
                'amount' => $amount,
                'user_id' => $id
            ]);
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
        }

        $newInvoice = $db->prepare("SELECT invoices.id AS invoice_id, amount, users.user_id, full_name 
            FROM invoices INNER JOIN users ON invoices.user_id = users.user_id
            WHERE email = :email");

        $newInvoice->execute([
            'email' => $email
        ]);

        $invoiceData = $newInvoice->fetch();
        var_dump($invoiceData);
        return View::make('index', ['title' => 'Home Page']);
        //automaticaly triger render method by __toString() by adding 
        // echo before return in resolve method in router.php
    }


}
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

    public function download()
    {
        $filename = 'Screenshot 2026-06-18 093801.png'; // Replace with your actual file name
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        readfile(STORAGE_PATH . $filename);
        exit;
    }

    public function upload()
    {
        return View::make('upload')->render(true);
    }

    public function handleUpload()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $uploadFile = STORAGE_PATH . basename($_FILES['file']['name']);

            if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
                return 'File uploaded successfully: ' . htmlspecialchars(basename($_FILES['file']['name']));
            } else {
                return 'File upload failed.';
            }
        }
        return "No file uploaded.";
    }
}

<?php
namespace App\Modals;
use App\Modal;
class user extends Modal
{
    public function create($name, $email)
    {

        $newUser = $this->db->prepare("INSERT INTO users (full_name, email, is_active, created_at)
             VALUES (:name, :email, 1, NOW())");

        $newUser->execute([
            'name' => $name,
            'email' => $email
        ]);


        return (int) $this->db->lastInsertId();

    }

}
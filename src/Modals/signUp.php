<?php
namespace App\Modals;
use App\Modal;
class signUp extends Modal
{
    public function __construct(protected User $userModel, protected Invoice $invoiceModel)
    {
        parent::__construct();

    }

    public function registor(array $userInfo, array $invoiceInfo)
    {
        try {
            $this->db->beginTransaction();

            $User_id = $this->userModel->create($userInfo['name'], $userInfo['email']);

            echo "user added USER ID:" . $User_id;

            $Invoice_id = $this->invoiceModel->create($invoiceInfo['amount'], $User_id);

            echo "invoice added invoice ID:" . $Invoice_id;
            $this->db->commit();
            return $Invoice_id;

        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo $e->getMessage();
        }

    }
}
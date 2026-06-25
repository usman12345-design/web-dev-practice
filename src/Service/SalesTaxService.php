<?php
namespace App\Service;

class SalesTaxService
{
    public function create(array $customer, float $amount): float
    {
        //sleep(1);
        if (is_array($customer)) {
            return $amount * 6.5 / 100;
        }
    }
}
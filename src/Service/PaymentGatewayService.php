<?php
namespace App\Service;

class PaymentGatewayService implements PaymentGatewayServiceInterface
{
    public function charge(array $customer, float $amount, float|int $tax): bool
    {
        //sleep(1);   
        return (bool) mt_rand(0, 1);

    }
}
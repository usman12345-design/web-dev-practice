<?php
namespace App\Service;

interface PaymentGatewayServiceInterface
{
    public function charge(array $customer, float $amount, float|int $tax): bool;

}
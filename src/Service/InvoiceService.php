<?php
declare(strict_types=1);
namespace App\Service;


class InvoiceService
{
    public function __construct(
        protected SalesTaxService $salesTaxService,
        protected PaymentGatewayServiceInterface $gatewayService,
        protected EmailService $emailService
    ) {
    }

    public function process(array $customer, float $amount): bool
    {
        //1- calculate tax
        $tax = $this->salesTaxService->create($customer, $amount);
        //2-process invoice
        if (!$this->gatewayService->charge($customer, $amount, $tax)) {
            return false;
        }
        ;
        //3- send recipt
        $this->emailService->send($customer, 'recipt');
        echo "prccessed";
        return true;
    }

}

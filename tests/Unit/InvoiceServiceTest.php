<?php
declare(strict_types=1);
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Service\SalesTaxService;
use App\Service\PaymentGatewayServiceInterface;
use App\Service\EmailService;
use App\Service\InvoiceService;


class InvoiceServiceTest extends TestCase
{
    public function test_process_method_works_successfully()
    {
        $salesTaxServiceMock = $this->createMock(SalesTaxService::class);
        $PaymentGatewayServiceMock = $this->createMock(PaymentGatewayServiceInterface::class);
        $EmailServiceMock = $this->createMock(EmailService::class);
        $salesTaxServiceMock->method('create')->willReturn(6.5);
        $PaymentGatewayServiceMock->method('charge')->willReturn(true);

        $invoiceService = new InvoiceService($salesTaxServiceMock, $PaymentGatewayServiceMock, $EmailServiceMock);
        $result = $invoiceService->process([], 100);
        $this->assertTrue($result);
    }
}
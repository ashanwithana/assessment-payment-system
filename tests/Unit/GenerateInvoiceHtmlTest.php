<?php

namespace Tests\Unit;

use App\Console\Commands\ProcessDailyPayout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GenerateInvoiceHtmlTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_generates_valid_invoice_html_with_payments_and_total()
    {
        $payments = new Collection([
            (object)[
                'date_time' => '2025-10-10 12:00:00',
                'reference_no' => 'REF-12345',
                'amount' => 100,
                'currency' => 'EUR',
                'amount_usd' => 110,
            ],
            (object)[
                'date_time' => '2025-10-10 15:00:00',
                'reference_no' => 'REF-67890',
                'amount' => 200,
                'currency' => 'USD',
                'amount_usd' => 200,
            ],
        ]);

        $command = new ProcessDailyPayout();

        // Act
        $html = $this->invokeMethod($command, 'generateInvoiceHtml', [$payments, 310]);

        // Assert
        $this->assertStringContainsString('<h1>Invoice</h1>', $html);
        $this->assertStringContainsString('REF-12345', $html);
        $this->assertStringContainsString('REF-67890', $html);
        $this->assertStringContainsString('Total USD: 310', $html);
    }

    /**
     * Helper to call protected/private methods for testing
     */
    protected function invokeMethod(&$object, $methodName, array $parameters = [])
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);

        return $method->invokeArgs($object, $parameters);
    }
}

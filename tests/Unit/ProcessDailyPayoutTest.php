<?php

namespace Tests\Unit;

use App\Jobs\SendInvoiceEmail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;


class ProcessDailyPayoutTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_creates_invoices_and_marks_payments_as_processed()
    {
        Queue::fake();

        $customer = Customer::factory()->create();

        $payments = Payment::factory()->count(3)->create([
            'customer_id' => $customer->id,
            'date_time' => now(),
            'amount_usd' => 100,
            'processed' => false,
        ]);

        $this->artisan('payout:process')
            ->expectsOutput('Daily payout processed.')
            ->assertExitCode(0);

        $invoice = Invoice::first();
        $this->assertNotNull($invoice);
        $this->assertEquals($customer->id, $invoice->customer_id);
        $this->assertEquals(300, $invoice->total_usd);

        $this->assertTrue($payments->fresh()->every(fn($p) => $p->processed));

        Queue::assertPushed(SendInvoiceEmail::class, function ($job) use ($invoice) {
            return $job->getInvoice()->id === $invoice->id;
        });
    }

    #[Test]
    public function it_skips_customers_without_records_for_today()
    {
        Queue::fake();

        $customer = Customer::factory()->create();

        Payment::factory()->create([
            'customer_id' => $customer->id,
            'date_time' => now()->subDay(),
            'processed' => false,
        ]);

        $this->artisan('payout:process')
            ->expectsOutput('Daily payout processed.')
            ->assertExitCode(0);

        $this->assertDatabaseCount('invoices', 0);
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_handles_multiple_customers_separately()
    {
        Queue::fake();

        $customer1 = Customer::factory()->create();
        $customer2 = Customer::factory()->create();

        Payment::factory()->create([
            'customer_id' => $customer1->id,
            'amount_usd' => 50,
            'date_time' => now(),
            'processed' => false,
        ]);

        Payment::factory()->create([
            'customer_id' => $customer2->id,
            'amount_usd' => 75,
            'date_time' => now(),
            'processed' => false,
        ]);

        $this->artisan('payout:process')->assertExitCode(0);

        $this->assertDatabaseCount('invoices', 2);
        $this->assertEquals(50, Invoice::where('customer_id', $customer1->id)->first()->total_usd);
        $this->assertEquals(75, Invoice::where('customer_id', $customer2->id)->first()->total_usd);
    }
}

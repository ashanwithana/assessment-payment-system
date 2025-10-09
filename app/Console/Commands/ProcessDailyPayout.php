<?php

namespace App\Console\Commands;

use App\Jobs\SendInvoiceEmail;
use App\Mail\InvoiceMail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ProcessDailyPayout extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payout:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process daily payouts and send invoices';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $today = now()->format('Y-m-d');

    $unprocessed = Payment::where('processed', false)
        ->whereDate('date_time', $today)
        ->get()
        ->groupBy('customer_id');

    foreach ($unprocessed as $customerId => $payments) {
        $customer = Customer::find($customerId);
        if (!$customer) continue;

        $totalUsd = $payments->sum('amount_usd');
        $invoiceHtml = $this->generateInvoiceHtml($payments, $totalUsd);

        $invoice = Invoice::create([
            'customer_id' => $customer->id,
            'total_usd' => $totalUsd,
            'invoice_html' => $invoiceHtml,
            'sent_at' => now(),
        ]);

        $payments->each(function ($payment) use ($invoice) {
            $payment->update([
                'processed' => true,
                'invoice_id' => $invoice->id
            ]);
        });

        SendInvoiceEmail::dispatch($invoice);
    }

    $this->info('Daily payout processed.');
}


    protected function generateInvoiceHtml($payments, $totalUsd)
    {
        $html = '<h1>Invoice</h1><table><thead><tr><th>Date</th><th>Ref</th><th>Amount</th><th>Currency</th><th>USD</th></tr></thead><tbody>';
        foreach ($payments as $p) {
            $html .= "<tr><td>{$p->date_time}</td><td>{$p->reference_no}</td><td>{$p->amount}</td><td>{$p->currency}</td><td>{$p->amount_usd}</td></tr>";
        }
        $html .= "</tbody></table><h2>Total USD: $totalUsd</h2>";
        return $html;
    }
}

<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Http\Requests\CSVStoreRequest;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessPaymentChunk implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    protected array $records;

    public function __construct(array $records)
    {
        $this->records = $records;
    }

    public function handle()
    {
        $client = new Client();
        $rules = (new CSVStoreRequest())->rules();

        $rates = Cache::remember('exchange_rates_usd', 3600, function () use ($client) {
            $apiKey = env('EXCHANGE_API_KEY');
            $url = "https://api.exchangerate.host/live?access_key={$apiKey}";
            $response = $client->get($url);
            $data = json_decode($response->getBody(), true);
            return $data['quotes'] ?? [];
        });

        foreach ($this->records as $record) {
            $validator = Validator::make($record, $rules);

            if ($validator->fails()) {
                PaymentLog::create([
                    'level' => 'error',
                    'message' => 'Validation failed: ' . json_encode($validator->errors()->all()),
                ]);
                continue;
            }

            try {
                $customer = Customer::firstOrCreate(
                    ['customer_id' => $record['customer_id']],
                    ['name' => $record['customer_name'], 'email' => $record['customer_email']]
                );

                if (Payment::where('reference_no', $record['reference_no'])->exists()) {
                    continue;
                }

                $currency = strtoupper(trim($record['currency']));
                $usdKey = 'USD' . $currency;
                $rate = $currency === 'USD' ? 1 : ($rates[$usdKey] ?? null);

                if (!$rate) {
                    throw new \Exception("Exchange rate not found for currency: $currency");
                }

                Payment::create([
                    'customer_id' => $customer->id,
                    'date_time' => $record['date_time'],
                    'reference_no' => $record['reference_no'],
                    'amount' => $record['amount'],
                    'currency' => $currency,
                    'amount_usd' => round($record['amount'] / $rate, 2),
                    'processed' => false,
                ]);
            } catch (\Exception $e) {
                PaymentLog::create([
                    'level' => 'error',
                    'message' => 'Chunk processing failed: ' . $e->getMessage(),
                ]);
            }
        }
    }
}

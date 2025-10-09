<?php

namespace App\Services;

use App\Http\Requests\CSVStoreRequest;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentLog;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;

class PaymentProcessorService
{
    protected $httpClient;

    public function __construct()
    {
        $this->httpClient = new Client();
    }

    public function processCsvFromS3($filePath)
    {
        try {
            $csvContent = Storage::disk('s3')->get($filePath);
            $csv = Reader::createFromString($csvContent);
            $csv->setHeaderOffset(0);

            $rates = $this->fetchExchangeRates();
            $rules = (new CSVStoreRequest())->rules();

            foreach ($csv->getRecords() as $record) {
                $validator = Validator::make($record, $rules);

                if ($validator->fails()) {
                    PaymentLog::create([
                        'level' => 'error',
                        'message' => 'Validation failed for record: ' . json_encode($record) .
                            ' - Errors: ' . json_encode($validator->errors()->all()),
                    ]);
                    continue;
                }

                try {
                    $customer = Customer::firstOrCreate(
                        ['customer_id' => $record['customer_id']],
                        [
                            'name' => $record['customer_name'],
                            'email' => $record['customer_email'],
                        ]
                    );

                    if (Payment::where('reference_no', $record['reference_no'])->exists()) {
                        PaymentLog::create([
                            'level' => 'skipped',
                            'message' => "Skipped duplicate payment: {$record['reference_no']}",
                        ]);
                        continue;
                    }

                    $currency = strtoupper(trim($record['currency']));
                    $usdKey = 'USD' . $currency;
                    $rate = $currency === 'USD' ? 1 : ($rates[$usdKey] ?? null);

                    if (!$rate) {
                        throw new \Exception("Exchange rate not found for currency: $currency");
                    }

                    $amountUsd = $record['amount'] / $rate;

                    $payment = Payment::create([
                        'customer_id' => $customer->id,
                        'date_time' => $record['date_time'],
                        'reference_no' => $record['reference_no'],
                        'amount' => $record['amount'],
                        'currency' => strtoupper($record['currency']),
                        'amount_usd' => round($amountUsd, 2),
                        'processed' => false,
                    ]);


                    PaymentLog::create([
                        'level' => 'info',
                        'message' => "Payment for {$customer->email} processed successfully in {$currency}.",
                    ]);
                } catch (\Exception $e) {
                    PaymentLog::create([
                        'level' => 'error',
                        'message' => 'Failed to process record: ' . json_encode($record) .
                            ' - ' . $e->getMessage(),
                    ]);
                }
            }
        } catch (\Exception $e) {
            PaymentLog::create([
                'level' => 'error',
                'message' => 'Failed to process CSV: ' . $e->getMessage(),
            ]);
            throw $e;
        }
    }


    protected function fetchExchangeRates()
    {
        return Cache::remember('exchange_rates_usd', 60 * 60, function () {
            $apiKey = env('EXCHANGE_API_KEY');
            $url = "https://api.exchangerate.host/live?access_key={$apiKey}";

            $response = $this->httpClient->get($url);
            $data = json_decode($response->getBody(), true);

            if (!isset($data['success']) || !$data['success']) {
                throw new \Exception('Failed to fetch exchange rates.');
            }

            return $data['quotes'] ?? [];
        });
    }
}

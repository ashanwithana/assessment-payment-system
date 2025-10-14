<?php

namespace App\Services;

use App\Jobs\ProcessPaymentChunk;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;

class PaymentProcessorService
{
    public function processCsvFromS3($filePath)
    {
        try {
            $csvStream = Storage::disk('s3')->readStream($filePath);
            $csv = Reader::createFromStream($csvStream);
            $csv->setHeaderOffset(0);

            $chunk = [];
            $count = 0;

            foreach ($csv->getRecords() as $record) {
                $chunk[] = $record;
                $count++;

                if ($count % 5000 === 0) {
                    dispatch(new ProcessPaymentChunk($chunk));
                    $chunk = [];
                }
            }

            if (!empty($chunk)) {
                dispatch(new ProcessPaymentChunk($chunk));
            }

            PaymentLog::create([
                'level' => 'info',
                'message' => "CSV split into chunks and dispatched successfully for {$count} records.",
            ]);
        } catch (\Exception $e) {
            PaymentLog::create([
                'level' => 'error',
                'message' => 'Failed to process CSV: ' . $e->getMessage(),
            ]);
            throw $e;
        }
    }
}

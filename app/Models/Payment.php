<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_email',
        'payment_date',
        'reference_number',
        'amount',
        'currency',
        'amount_usd',
        'processed',
        'invoice_id'
    ];

    public function log($level, $message)
    {
        PaymentLog::create([
            'payment_id' => $this->id,
            'level' => $level,
            'message' => $message,
        ]);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}

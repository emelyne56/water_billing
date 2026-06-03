<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'meter_id',
        'usage',
        'rate',
        'amount',
        'billing_date',
        'due_date',
        'status',
    ];

    protected $casts = [
        'usage' => 'integer',
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
        'billing_date' => 'date',
        'due_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function meter()
    {
        return $this->belongsTo(Meter::class);
    }
}

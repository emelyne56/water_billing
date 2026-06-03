<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'meter_number',
        'previous_reading',
        'current_reading',
        'status',
    ];

    protected $casts = [
        'previous_reading' => 'integer',
        'current_reading' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}

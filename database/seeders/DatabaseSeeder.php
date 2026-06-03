<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $customer = Customer::create([
            'name' => 'Kigali Water Works',
            'address' => '123 Main Street, Kigali',
            'phone' => '+250 788 123 456',
        ]);

        $meter = Meter::create([
            'customer_id' => $customer->id,
            'meter_number' => 'KM-1001',
            'previous_reading' => 1200,
            'current_reading' => 1250,
            'status' => 'active',
        ]);

        Bill::create([
            'customer_id' => $customer->id,
            'meter_id' => $meter->id,
            'usage' => 50,
            'rate' => 1.50,
            'amount' => 75.00,
            'billing_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->addDays(25)->toDateString(),
            'status' => 'unpaid',
        ]);
    }
}

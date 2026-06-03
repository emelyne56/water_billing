<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'customerCount' => Customer::count(),
            'meterCount' => Meter::count(),
            'billCount' => Bill::count(),
            'unpaidTotal' => Bill::where('status', 'unpaid')->sum('amount'),
            'recentBills' => Bill::with(['customer', 'meter'])->latest('billing_date')->limit(5)->get(),
        ]);
    }
}

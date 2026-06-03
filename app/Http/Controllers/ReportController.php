<?php

namespace App\Http\Controllers;

use App\Models\Bill;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'totalBills' => Bill::count(),
            'totalAmount' => Bill::sum('amount'),
            'unpaidAmount' => Bill::where('status', 'unpaid')->sum('amount'),
            'recentUnpaid' => Bill::with('customer')->where('status', 'unpaid')->latest('billing_date')->limit(10)->get(),
        ]);
    }
}

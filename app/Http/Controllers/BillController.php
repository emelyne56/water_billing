<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index()
    {
        return view('bills.index', [
            'bills' => Bill::with(['customer', 'meter'])->latest('billing_date')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('bills.form', [
            'bill' => new Bill(),
            'customers' => Customer::orderBy('name')->get(),
            'meters' => Meter::with('customer')->orderBy('meter_number')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'meter_id' => 'required|exists:meters,id',
            'current_reading' => 'required|integer|min:0',
            'rate' => 'required|numeric|min:0',
            'billing_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:billing_date',
            'status' => 'required|string|max:50',
        ]);

        $meter = Meter::findOrFail($data['meter_id']);
        $usage = max(0, $data['current_reading'] - $meter->previous_reading);
        $amount = $usage * $data['rate'];

        $bill = Bill::create([
            'customer_id' => $data['customer_id'],
            'meter_id' => $data['meter_id'],
            'usage' => $usage,
            'rate' => $data['rate'],
            'amount' => $amount,
            'billing_date' => $data['billing_date'],
            'due_date' => $data['due_date'],
            'status' => $data['status'],
        ]);

        $meter->update([
            'previous_reading' => $data['current_reading'],
            'current_reading' => $data['current_reading'],
        ]);

        return redirect()->route('bills.index')->with('success', 'Bill generated successfully.');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();

        return redirect()->route('bills.index')->with('success', 'Bill deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Meter;
use Illuminate\Http\Request;

class MeterController extends Controller
{
    public function index()
    {
        return view('meters.index', [
            'meters' => Meter::with('customer')->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('meters.form', [
            'meter' => new Meter(),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'meter_number' => 'required|string|max:100|unique:meters,meter_number',
            'previous_reading' => 'required|integer|min:0',
            'current_reading' => 'required|integer|min:0',
            'status' => 'required|string|max:50',
        ]);

        Meter::create($data);

        return redirect()->route('meters.index')->with('success', 'Meter created successfully.');
    }

    public function edit(Meter $meter)
    {
        return view('meters.form', [
            'meter' => $meter,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Meter $meter)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'meter_number' => "required|string|max:100|unique:meters,meter_number,{$meter->id}",
            'previous_reading' => 'required|integer|min:0',
            'current_reading' => 'required|integer|min:0',
            'status' => 'required|string|max:50',
        ]);

        $meter->update($data);

        return redirect()->route('meters.index')->with('success', 'Meter updated successfully.');
    }

    public function destroy(Meter $meter)
    {
        $meter->delete();

        return redirect()->route('meters.index')->with('success', 'Meter deleted successfully.');
    }
}

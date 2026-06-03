@extends('layouts.app')

@section('title', 'Generate Bill')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>Generate Bill</h1>
                <p class="text-sm text-slate-500">Create a new billing record</p>
            </div>
            <a href="{{ route('bills.index') }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Bills
            </a>
        </div>

        <div class="card form-card">
            <div class="card-body">
                <form method="POST" action="{{ route('bills.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select id="customer_id" name="customer_id" class="form-select" required>
                            <option value="">Select customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="meter_id" class="form-label">Meter</label>
                        <select id="meter_id" name="meter_id" class="form-select" required>
                            <option value="">Select meter</option>
                            @foreach ($meters as $meter)
                                <option value="{{ $meter->id }}" {{ old('meter_id') == $meter->id ? 'selected' : '' }}>{{ $meter->meter_number }} ({{ $meter->customer->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="current_reading" class="form-label">Current Reading</label>
                        <input id="current_reading" name="current_reading" type="number" min="0" value="{{ old('current_reading') }}"
                               class="form-input" placeholder="Enter current meter reading" required>
                    </div>

                    <div class="form-group">
                        <label for="rate" class="form-label">Rate (per unit)</label>
                        <input id="rate" name="rate" type="number" min="0" step="0.01" value="{{ old('rate', 1.50) }}"
                               class="form-input" placeholder="Enter rate per unit" required>
                    </div>

                    <div class="grid gap-4" style="grid-template-columns: 1fr 1fr;">
                        <div class="form-group">
                            <label for="billing_date" class="form-label">Billing Date</label>
                            <input id="billing_date" name="billing_date" type="date" value="{{ old('billing_date', now()->toDateString()) }}"
                                   class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input id="due_date" name="due_date" type="date" value="{{ old('due_date', now()->addDays(30)->toDateString()) }}"
                                   class="form-input" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="unpaid" selected>Unpaid</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Generate Bill
                        </button>
                        <a href="{{ route('bills.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

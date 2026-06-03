@extends('layouts.app')

@section('title', $meter->exists ? 'Edit Meter' : 'Add Meter')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>{{ $meter->exists ? 'Edit Meter' : 'Add Meter' }}</h1>
                <p class="text-sm text-slate-500">{{ $meter->exists ? 'Update meter information' : 'Register a new water meter' }}</p>
            </div>
            <a href="{{ route('meters.index') }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Meters
            </a>
        </div>

        <div class="card form-card">
            <div class="card-body">
                <form method="POST" action="{{ $meter->exists ? route('meters.update', $meter) : route('meters.store') }}">
                    @csrf
                    @if ($meter->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select id="customer_id" name="customer_id" class="form-select" required>
                            <option value="">Select customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $meter->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="meter_number" class="form-label">Meter Number</label>
                        <input id="meter_number" name="meter_number" type="text" value="{{ old('meter_number', $meter->meter_number) }}"
                               class="form-input" placeholder="e.g. WTR-001" required>
                    </div>

                    <div class="grid gap-4" style="grid-template-columns: 1fr 1fr;">
                        <div class="form-group">
                            <label for="previous_reading" class="form-label">Previous Reading</label>
                            <input id="previous_reading" name="previous_reading" type="number" min="0" value="{{ old('previous_reading', $meter->previous_reading) }}"
                                   class="form-input" placeholder="0" required>
                        </div>
                        <div class="form-group">
                            <label for="current_reading" class="form-label">Current Reading</label>
                            <input id="current_reading" name="current_reading" type="number" min="0" value="{{ old('current_reading', $meter->current_reading) }}"
                                   class="form-input" placeholder="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <input id="status" name="status" type="text" value="{{ old('status', $meter->status ?? 'active') }}"
                               class="form-input" placeholder="active" required>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ $meter->exists ? 'Update Meter' : 'Save Meter' }}
                        </button>
                        <a href="{{ route('meters.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

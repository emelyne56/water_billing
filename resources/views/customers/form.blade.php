@extends('layouts.app')

@section('title', $customer->exists ? 'Edit Customer' : 'Add Customer')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>{{ $customer->exists ? 'Edit Customer' : 'Add Customer' }}</h1>
                <p class="text-sm text-slate-500">{{ $customer->exists ? 'Update customer information' : 'Add a new customer to the system' }}</p>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Customers
            </a>
        </div>

        <div class="card form-card">
            <div class="card-body">
                <form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}">
                    @csrf
                    @if ($customer->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $customer->name) }}"
                               class="form-input" placeholder="Enter customer name" required>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" rows="3" class="form-textarea" placeholder="Enter complete address" required>{{ old('address', $customer->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $customer->phone) }}"
                               class="form-input" placeholder="e.g. 0917-123-4567">
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ $customer->exists ? 'Update Customer' : 'Save Customer' }}
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

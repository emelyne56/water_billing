@extends('layouts.app')

@section('title', 'Bills')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>Bills</h1>
                <p class="text-sm text-slate-500">Manage all billing records</p>
            </div>
            <a href="{{ route('bills.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Generate Bill
            </a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Meter</th>
                                <th>Usage</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bills as $bill)
                                <tr>
                                    <td class="font-medium text-slate-700">{{ $bill->customer->name }}</td>
                                    <td><code class="text-xs bg-slate-100 px-2 py-0.5 rounded font-mono">{{ $bill->meter->meter_number }}</code></td>
                                    <td>{{ number_format($bill->usage) }} units</td>
                                    <td>₱{{ number_format($bill->rate, 2) }}</td>
                                    <td class="font-medium">₱{{ number_format($bill->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $bill->status === 'paid' ? 'paid' : 'unpaid' }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                    <td class="text-slate-500">{{ $bill->due_date->format('M d, Y') }}</td>
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('bills.destroy', $bill) }}" method="POST" onsubmit="return confirm('Delete this bill?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-link action-link-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                            </div>
                                            <p>No bills found.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{ $bills->links() }}
    </div>
@endsection

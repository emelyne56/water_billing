@extends('layouts.app')

@section('title', 'Billing Reports')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>Billing Reports</h1>
                <p class="text-sm text-slate-500">Summary and analytics of your billing data</p>
            </div>
        </div>

        <div class="grid gap-4 mb-6" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <div class="stat-card stat-card-blue">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <div class="stat-label">Total Bills</div>
                <div class="stat-value">{{ $totalBills }}</div>
            </div>

            <div class="stat-card stat-card-green">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="stat-label">Total Amount</div>
                <div class="stat-value">₱{{ number_format($totalAmount, 2) }}</div>
            </div>

            <div class="stat-card stat-card-amber">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <div class="stat-label">Unpaid Amount</div>
                <div class="stat-value">₱{{ number_format($unpaidAmount, 2) }}</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-slate-800">Recent Unpaid Bills</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentUnpaid as $bill)
                                <tr>
                                    <td class="font-medium text-slate-700">{{ $bill->customer->name }}</td>
                                    <td class="font-medium">₱{{ number_format($bill->amount, 2) }}</td>
                                    <td class="text-slate-500">
                                        <span class="{{ $bill->due_date->isPast() ? 'text-red-600 font-medium' : '' }}">
                                            {{ $bill->due_date->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-unpaid">Unpaid</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            </div>
                                            <p>No overdue or unpaid bills found.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

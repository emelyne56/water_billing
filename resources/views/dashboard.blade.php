@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="fade-in">
        {{-- Welcome --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800" style="letter-spacing: -0.025em;">Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Overview of your water billing system</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid gap-4 mb-6" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <div class="stat-card stat-card-blue">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-label">Total Customers</div>
                <div class="stat-value">{{ $customerCount }}</div>
            </div>

            <div class="stat-card stat-card-green">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <div class="stat-label">Total Meters</div>
                <div class="stat-value">{{ $meterCount }}</div>
            </div>

            <div class="stat-card stat-card-amber">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div class="stat-label">Total Bills</div>
                <div class="stat-value">{{ $billCount }}</div>
            </div>

            <div class="stat-card stat-card-purple">
                <div class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="stat-label">Unpaid Total</div>
                <div class="stat-value">₱{{ number_format($unpaidTotal, 2) }}</div>
            </div>
        </div>

        {{-- Recent Bills --}}
        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-slate-800">Recent Bills</h2>
                <a href="{{ route('bills.create') }}" class="btn btn-primary btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Generate Bill
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Meter</th>
                                <th>Usage</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBills as $bill)
                                <tr>
                                    <td class="font-medium text-slate-700">{{ $bill->customer->name }}</td>
                                    <td><code class="text-xs bg-slate-100 px-2 py-0.5 rounded font-mono">{{ $bill->meter->meter_number }}</code></td>
                                    <td>{{ number_format($bill->usage) }} units</td>
                                    <td class="font-medium">₱{{ number_format($bill->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $bill->status === 'paid' ? 'paid' : 'unpaid' }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                            </div>
                                            <p>No recent bills found.</p>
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

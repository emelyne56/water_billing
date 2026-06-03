@extends('layouts.app')

@section('title', 'Meters')

@section('content')
    <div class="fade-in">
        <div class="page-header">
            <div>
                <h1>Meters</h1>
                <p class="text-sm text-slate-500">Manage water meter records</p>
            </div>
            <a href="{{ route('meters.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Meter
            </a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Meter Number</th>
                                <th>Customer</th>
                                <th>Previous</th>
                                <th>Current</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($meters as $meter)
                                <tr>
                                    <td><code class="text-sm bg-slate-100 px-2 py-0.5 rounded font-mono font-semibold">{{ $meter->meter_number }}</code></td>
                                    <td class="font-medium text-slate-700">{{ $meter->customer->name }}</td>
                                    <td class="text-slate-500">{{ number_format($meter->previous_reading) }}</td>
                                    <td class="text-slate-500">{{ number_format($meter->current_reading) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $meter->status === 'active' ? 'active' : 'inactive' }}">
                                            {{ ucfirst($meter->status) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('meters.edit', $meter) }}" class="action-link">Edit</a>
                                            <form action="{{ route('meters.destroy', $meter) }}" method="POST" onsubmit="return confirm('Delete this meter?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-link action-link-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                            </div>
                                            <p>No meters found.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{ $meters->links() }}
    </div>
@endsection

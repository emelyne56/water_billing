<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Water Billing System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /* Minimal inline fallback */
            body { font-family: system-ui, sans-serif; margin: 0; padding: 1rem; background: #f8fafc; color: #1e293b; }
            .card { background: #fff; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,.1); margin-bottom: 1rem; }
        </style>
    @endif
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="app-wrapper">
        {{-- Header --}}
        <header class="app-header">
            <div class="app-main" style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;">
                <div class="flex items-center justify-between" style="height: 4rem;">
                    {{-- Brand --}}
                    @auth
                        <a href="{{ route('dashboard') }}" class="brand">
                    @else
                        <a href="{{ route('login') }}" class="brand">
                    @endauth
                        <span class="brand-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        </span>
                        Water Billing System
                    </a>

                    {{-- Navigation --}}
                    @auth
                        <nav class="flex items-center gap-1">
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Customers</a>
                            <a href="{{ route('meters.index') }}" class="{{ request()->routeIs('meters.*') ? 'active' : '' }}">Meters</a>
                            <a href="{{ route('bills.index') }}" class="{{ request()->routeIs('bills.*') ? 'active' : '' }}">Bills</a>
                            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
                            <span class="nav-separator"></span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-sm text-white" style="background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.15);">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    Logout
                                </button>
                            </form>
                        </nav>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1">
            <div class="app-main">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success fade-in" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error fade-in" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <ul class="m-0 p-0" style="list-style: none;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            &copy; {{ date('Y') }} Water Billing System. All rights reserved.
        </footer>
    </div>
</body>
</html>

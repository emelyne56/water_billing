@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="login-page">
        <div class="login-card fade-in">
            <div class="login-header">
                <div class="login-logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h1>Create Account</h1>
                <p class="login-subtitle">Register for a new account</p>
            </div>

            <form method="POST" action="{{ route('register.attempt') }}">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="form-input" placeholder="Enter your full name">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="form-input" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" required
                           class="form-input" placeholder="Min. 8 characters">
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="form-input" placeholder="Re-enter your password">
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-full" style="justify-content: center; margin-top: 0.5rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                    Create Account
                </button>
            </form>

            <div class="text-center mt-4 pt-4" style="border-top: 1px solid #e2e8f0;">
                <p class="text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-water-600 hover:text-water-700" style="text-decoration: none;">Sign in</a>
                </p>
            </div>
        </div>
    </div>
@endsection

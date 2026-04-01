@extends('layouts.guest')

@section('title', 'Create Account — '.config('app.name'))

@section('content')
<div class="fj-auth-card">
    <div style="text-align: center; padding: 2rem 2rem 1rem;">
        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
            <div class="fj-sidebar__logo" style="width: 4.5rem; height: 4.5rem; border-radius: 9999px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
        </div>
        <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0;">Create Account</h1>
        <p class="fj-text-sm fj-text-muted" style="margin: 0.5rem 0 0;">Sign up to start your journaling journey</p>
    </div>
    <div style="padding: 0 2rem 2rem;">
        <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
            @csrf
            <div>
                <label class="fj-label" for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="fj-input @error('name') is-invalid @enderror" placeholder="John Doe" required autocomplete="name" autofocus>
                @error('name')<p class="fj-text-sm" style="color: #dc2626; margin: 0.25rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="fj-input @error('email') is-invalid @enderror" placeholder="john@example.com" required autocomplete="email">
                @error('email')<p class="fj-text-sm" style="color: #dc2626; margin: 0.25rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password">Password</label>
                <input id="password" type="password" name="password" class="fj-input @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="new-password">
                @error('password')<p class="fj-text-sm" style="color: #dc2626; margin: 0.25rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" class="fj-input" placeholder="••••••••" required autocomplete="new-password">
            </div>
            <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">Create Account</button>
        </form>
        <p class="fj-text-sm" style="text-align: center; margin-top: 1.5rem;">
            Already have an account?
            <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 500;">Sign in</a>
        </p>
    </div>
</div>
@endsection

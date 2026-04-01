@extends('layouts.guest')

@section('title', 'Welcome Back — '.config('app.name'))

@section('content')
<div class="fj-auth-card">
    <div style="text-align: center; padding: 2rem 2rem 1rem;">
        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
            <div class="fj-sidebar__logo" style="width: 4.5rem; height: 4.5rem; border-radius: 9999px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
        </div>
        <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0;">Welcome Back</h1>
        <p class="fj-text-sm fj-text-muted" style="margin: 0.5rem 0 0;">Sign in to continue your journaling</p>
    </div>
    <div style="padding: 0 2rem 2rem;">
        <form method="POST" action="{{ route('login') }}" class="fj-space-y-6" style="display: flex; flex-direction: column; gap: 1.25rem;">
            @csrf
            <div>
                <label class="fj-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="fj-input @error('email') is-invalid @enderror" placeholder="john@example.com" required autocomplete="email" autofocus>
                @error('email')<p class="fj-text-sm" style="color: #dc2626; margin: 0.25rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password">Password</label>
                <input id="password" type="password" name="password" class="fj-input @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                @error('password')<p class="fj-text-sm" style="color: #dc2626; margin: 0.25rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label fj-text-sm" for="remember">{{ __('Remember Me') }}</label>
            </div>
            <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">Sign In</button>
        </form>
        <div style="margin-top: 1.5rem; text-align: center;">
            <p class="fj-text-sm fj-text-muted" style="margin: 0 0 0.75rem;">Demo credentials:</p>
            <div style="padding: 1rem; background: linear-gradient(135deg, #faf5ff 0%, #eff6ff 100%); border-radius: 1rem; border: 1px solid #f3e8ff; font-size: 0.75rem; text-align: left; line-height: 1.5;">
                <div><strong>User:</strong> sam@example.com / password123</div>
                <div><strong>Admin:</strong> admin@journal.com / admin123</div>
            </div>
        </div>
        <p class="fj-text-sm" style="text-align: center; margin-top: 1.5rem;">
            Don't have an account?
            <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 500;">Sign up</a>
        </p>
        @if (Route::has('password.request'))
            <p class="fj-text-sm" style="text-align: center; margin-top: 0.75rem;">
                <a href="{{ route('password.request') }}" style="color: var(--muted-foreground);">Forgot password?</a>
            </p>
        @endif
    </div>
</div>
@endsection

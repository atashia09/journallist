@extends('layouts.guest')

@section('title', __('Reset Password'))

@section('content')
<div class="fj-auth-card">
    <div style="padding: 2rem;">
        <h1 class="fj-font-serif" style="font-size: 1.5rem; margin: 0 0 1rem;">{{ __('Reset Password') }}</h1>
        <form method="POST" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="fj-label" for="email">{{ __('Email Address') }}</label>
                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" class="fj-input @error('email') is-invalid @enderror" required autocomplete="email">
                @error('email')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" class="fj-input @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password-confirm">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" name="password_confirmation" class="fj-input" required autocomplete="new-password">
            </div>
            <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">{{ __('Reset Password') }}</button>
        </form>
    </div>
</div>
@endsection

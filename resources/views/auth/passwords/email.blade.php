@extends('layouts.guest')

@section('title', __('Reset Password'))

@section('content')
<div class="fj-auth-card">
    <div style="padding: 2rem;">
        <h1 class="fj-font-serif" style="font-size: 1.5rem; margin: 0 0 1rem;">{{ __('Reset Password') }}</h1>
        @if (session('status'))
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('password.email') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <div>
                <label class="fj-label" for="email">{{ __('Email Address') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="fj-input @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
                @error('email')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">{{ __('Send Password Reset Link') }}</button>
        </form>
    </div>
</div>
@endsection

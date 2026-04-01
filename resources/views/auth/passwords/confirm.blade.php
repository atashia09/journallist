@extends('layouts.guest')

@section('title', __('Confirm Password'))

@section('content')
<div class="fj-auth-card">
    <div style="padding: 2rem;">
        <p class="fj-text-sm" style="margin: 0 0 1rem;">{{ __('Please confirm your password before continuing.') }}</p>
        <form method="POST" action="{{ route('password.confirm') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <div>
                <label class="fj-label" for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" class="fj-input @error('password') is-invalid @enderror" required autocomplete="current-password">
                @error('password')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">{{ __('Confirm Password') }}</button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.guest')

@section('title', __('Verify Email'))

@section('content')
<div class="fj-auth-card">
    <div style="padding: 2rem;">
        <h1 class="fj-font-serif" style="font-size: 1.25rem; margin: 0 0 1rem;">{{ __('Verify Your Email Address') }}</h1>
        @if (session('resent'))
            <div class="alert alert-success mb-3">{{ __('A fresh verification link has been sent to your email address.') }}</div>
        @endif
        <p class="fj-text-sm">{{ __('Before proceeding, please check your email for a verification link.') }}</p>
        <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-link p-0">{{ __('click here to request another') }}</button>.
        </form>
    </div>
</div>
@endsection

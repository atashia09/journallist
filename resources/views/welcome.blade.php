@extends('layouts.guest')

@section('title', 'Daily Journal')

@section('content')
<div class="fj-welcome-hero">
    <div class="fj-welcome-inner">
        <div class="fj-mb-4" style="display: flex; justify-content: center;">
            <div style="position: relative;">
                <div style="position: absolute; inset: 0; background: #60a5fa; border-radius: 9999px; filter: blur(2rem); opacity: 0.2;"></div>
                <div style="position: relative; background: #fff; padding: 2rem; border-radius: 9999px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
            </div>
        </div>
        <h1 class="fj-font-serif" style="font-size: 2.25rem; margin: 0 0 1rem; color: #111827;">Daily Journal</h1>
        <p style="font-size: 1.25rem; color: #4b5563; margin: 0 0 2rem;">Start keeping track of your life</p>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <a href="{{ route('register') }}" class="fj-btn fj-btn--primary fj-btn--block">Get Started</a>
            <a href="{{ route('login') }}" class="fj-btn fj-btn--outline fj-btn--block">I already have an account</a>
        </div>
        <p class="fj-text-sm fj-text-muted" style="margin-top: 2rem;">Your personal space to capture thoughts, moments, and memories</p>
    </div>
</div>
@endsection

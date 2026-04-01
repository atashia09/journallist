@extends('layouts.app')

@section('title', 'Edit user — '.config('app.name'))

@section('content')
<div style="max-width: 28rem;">
    <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0 0 1.5rem;">Edit user</h1>
    <div class="fj-card fj-card--shadow-lg" style="padding: 1.5rem;">
        <form method="POST" action="{{ route('users.update', $user) }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            @method('PUT')
            <div>
                <label class="fj-label" for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="fj-input" required>
                @error('name')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="fj-input" required>
                @error('email')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password">New password <span class="fj-text-xs fj-text-muted">(optional)</span></label>
                <input id="password" type="password" name="password" class="fj-input" autocomplete="new-password">
                @error('password')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="fj-input" autocomplete="new-password">
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="fj-btn fj-btn--primary">Save changes</button>
                <a href="{{ route('users.index') }}" class="fj-btn fj-btn--outline">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@php
    $tab = $tab ?? 'profile';
@endphp

@section('title', 'Profile — '.config('app.name'))

@section('content')
<div class="fj-profile-max">
    <div style="margin-bottom: 1.5rem;">
        <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0;">Profile Settings</h1>
        <p class="fj-text-sm fj-text-muted fj-mt-1" style="margin: 0.25rem 0 0;">Manage your account information</p>
    </div>

    <div class="fj-tabs">
        <a href="{{ route('profile.show', ['tab' => 'profile']) }}" class="{{ $tab === 'profile' ? 'fj-tabs--active' : '' }}">Profile</a>
        <a href="{{ route('profile.show', ['tab' => 'password']) }}" class="{{ $tab === 'password' ? 'fj-tabs--active' : '' }}">Password</a>
    </div>

    @if ($tab === 'profile')
        <div class="fj-card fj-card--shadow-lg fj-card--flush" style="padding: 1.5rem;">
            <h2 class="fj-font-serif" style="font-size: 1.25rem; margin: 0 0 0.25rem;">Profile Information</h2>
            <p class="fj-text-sm fj-text-muted" style="margin: 0 0 1.5rem;">Update your personal details</p>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.25rem;">
                @csrf
                @method('PUT')
                <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                    <label for="avatar" style="position: relative; cursor: pointer;">
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="d-none">
                        <div class="fj-avatar" style="width: 7rem; height: 7rem; font-size: 2rem; border: 4px solid #fff; box-shadow: 0 4px 14px rgba(0,0,0,0.1);">
                            @if ($user->avatar)
                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <span style="position: absolute; bottom: 0; right: 0; width: 2.25rem; height: 2.25rem; background: var(--primary); border-radius: 9999px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                        </span>
                    </label>
                    <p class="fj-text-sm fj-text-muted" style="margin: 0;">Click image to upload profile picture</p>
                </div>
                @error('avatar')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror

                <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fj-label" for="name">Full Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="fj-input" required>
                            @error('name')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="fj-label" for="email">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="fj-input" required>
                            @error('email')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="fj-label" for="address">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}" class="fj-input">
                        @error('address')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="fj-label" for="gender">Gender</label>
                        <select id="gender" name="gender" class="fj-input">
                            <option value="">— Select —</option>
                            <option value="Female" @selected(old('gender', $user->gender) === 'Female')>Female</option>
                            <option value="Male" @selected(old('gender', $user->gender) === 'Male')>Male</option>
                            <option value="Non-binary" @selected(old('gender', $user->gender) === 'Non-binary')>Non-binary</option>
                            <option value="Prefer not to say" @selected(old('gender', $user->gender) === 'Prefer not to say')>Prefer not to say</option>
                        </select>
                        @error('gender')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                    </div>
                <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Save Changes
                </button>
            </form>
        </div>
    @else
        <div class="fj-card fj-card--shadow-lg fj-card--flush" style="padding: 1.5rem;">
            <h2 class="fj-font-serif" style="font-size: 1.25rem; margin: 0 0 0.25rem;">Change Password</h2>
            <p class="fj-text-sm fj-text-muted" style="margin: 0 0 1.5rem;">Update your password to keep your account secure</p>
            <form method="POST" action="{{ route('profile.password') }}" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf
                @method('PUT')
                <div>
                    <label class="fj-label" for="current_password">Current Password</label>
                    <input id="current_password" type="password" name="current_password" class="fj-input" required autocomplete="current-password">
                    @error('current_password')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="fj-label" for="password">New Password</label>
                    <input id="password" type="password" name="password" class="fj-input" required autocomplete="new-password">
                    @error('password')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="fj-label" for="password_confirmation">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="fj-input" required autocomplete="new-password">
                </div>
                <button type="submit" class="fj-btn fj-btn--primary fj-btn--block">Change Password</button>
            </form>
        </div>
    @endif
</div>
@endsection

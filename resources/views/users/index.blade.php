@extends('layouts.app')

@section('title', 'Users — '.config('app.name'))

@section('content')
<div class="fj-space-y-6">
    <div class="fj-flex-between" style="align-items: center;">
        <div>
            <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0;">Users Management</h1>
            <p class="fj-text-sm fj-text-muted fj-mt-1" style="margin: 0.25rem 0 0;">Manage all registered users</p>
        </div>
        <a href="{{ route('users.create') }}" class="fj-btn fj-btn--primary fj-btn--sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Add User
        </a>
    </div>

    <div class="fj-card" style="overflow: hidden;">
        <div class="fj-table-wrap">
            <table class="fj-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div class="fj-avatar" style="width: 2rem; height: 2rem; font-size: 0.75rem;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <span>{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="fj-badge {{ $user->is_admin ? 'fj-badge--admin' : 'fj-badge--user' }}">{{ $user->is_admin ? 'admin' : 'user' }}</span>
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <a href="{{ route('users.edit', $user) }}" class="fj-btn fj-btn--ghost fj-btn--sm">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="fj-btn fj-btn--ghost fj-btn--sm" style="color: #dc2626;">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="fj-text-muted" style="text-align: center; padding: 2rem;">No users.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div style="padding: 0.75rem 1rem;">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Journal — '.config('app.name'))

@section('content')
<div class="fj-space-y-6">
    <div class="fj-flex-between" style="align-items: center;">
        <div>
            <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0;">Journal Entries</h1>
            <p class="fj-text-sm fj-text-muted fj-mt-1" style="margin: 0.25rem 0 0;">Your personal memories and thoughts</p>
        </div>
        <a href="{{ route('journal.create') }}" class="fj-btn fj-btn--primary fj-btn--sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            New Entry
        </a>
    </div>

    <form method="GET" action="{{ route('journal.index') }}" class="fj-flex-between" style="gap: 0.75rem;">
        <div style="position: relative; flex: 1; min-width: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); pointer-events: none;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="search" value="{{ $search }}" placeholder="Search entries..." class="fj-input" style="padding-left: 2.25rem; border-radius: 9999px;">
        </div>
        <button type="submit" class="fj-btn fj-btn--outline fj-btn--sm" style="border-radius: 9999px;">Search</button>
    </form>

    @if ($entries->isEmpty())
        <div class="fj-card">
            <div style="padding: 4rem 1rem; text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
                <h3 class="fj-font-serif" style="margin: 0 0 0.5rem;">No entries found</h3>
                <p class="fj-text-sm fj-text-muted fj-mb-4">
                    {{ $search ? 'Try adjusting your search' : 'Start documenting your journey' }}
                </p>
                @if (! $search)
                    <a href="{{ route('journal.create') }}" class="fj-btn fj-btn--primary fj-btn--sm">Create Your First Entry</a>
                @endif
            </div>
        </div>
    @else
        <div class="fj-journal-grid">
            @foreach ($entries as $entry)
                @php
                    $moodKey = $entry->mood ? strtolower($entry->mood) : null;
                    $def = $moodKey ? collect($moodDefs)->firstWhere('name', $moodKey) : null;
                @endphp
                <div class="fj-card fj-card--shadow-lg" style="overflow: hidden;">
                    <div style="padding: 1rem;">
                        <div style="display: flex; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <span style="font-size: 1.875rem;">{{ $def ? $def['emoji'] : '📝' }}</span>
                            <div style="flex: 1; min-width: 0;">
                                <p class="fj-text-xs fj-text-muted" style="margin: 0;">{{ $entry->entry_date->format('d F Y') }}</p>
                                @if ($def)
                                    <span class="{{ $def['chip'] }}" style="margin-top: 0.25rem;">{{ $entry->mood }}</span>
                                @endif
                            </div>
                        </div>
                        <h4 class="fj-line-clamp-1" style="margin: 0 0 0.5rem; font-weight: 500;">{{ $entry->title }}</h4>
                        <p class="fj-text-sm fj-text-muted fj-line-clamp-2" style="margin: 0 0 0.75rem;">{{ $entry->content }}</p>
                        <div style="display: flex; gap: 0.25rem; padding-top: 0.5rem; border-top: 1px solid #f3f4f6;">
                            <a href="{{ route('journal.edit', $entry) }}" class="fj-btn fj-btn--ghost fj-btn--sm" style="flex: 1;">Edit</a>
                            <form action="{{ route('journal.destroy', $entry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this entry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="fj-btn fj-btn--ghost fj-btn--sm" style="color: #dc2626;">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($entries->hasPages())
            <div style="margin-top: 1rem;">{{ $entries->links() }}</div>
        @endif
    @endif
</div>
@endsection

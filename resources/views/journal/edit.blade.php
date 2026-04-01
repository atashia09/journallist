@extends('layouts.app')

@section('title', 'Edit entry — '.config('app.name'))

@section('content')
<div style="max-width: 42rem;">
    <h1 class="fj-font-serif" style="font-size: 1.875rem; margin: 0 0 1.5rem;">Edit journal entry</h1>
    <div class="fj-card fj-card--shadow-lg" style="padding: 1.5rem;">
        <form method="POST" action="{{ route('journal.update', $journal) }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            @method('PUT')
            <div>
                <label class="fj-label" for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $journal->title) }}" class="fj-input @error('title') is-invalid @enderror" required maxlength="255">
                @error('title')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="mood">Mood</label>
                <select id="mood" name="mood" class="fj-input">
                    <option value="">— Optional —</option>
                    @foreach ($moodDefs as $m)
                        <option value="{{ $m['name'] }}" @selected(old('mood', $journal->mood) === $m['name'])>{{ $m['label'] }}</option>
                    @endforeach
                </select>
                @error('mood')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="entry_date">Date</label>
                <input id="entry_date" type="date" name="entry_date" value="{{ old('entry_date', $journal->entry_date->toDateString()) }}" class="fj-input @error('entry_date') is-invalid @enderror" required>
                @error('entry_date')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="fj-label" for="content">Content</label>
                <textarea id="content" name="content" rows="8" class="fj-input @error('content') is-invalid @enderror" style="resize: vertical;">{{ old('content', $journal->content) }}</textarea>
                @error('content')<p class="fj-text-sm" style="color: #dc2626;">{{ $message }}</p>@enderror
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="fj-btn fj-btn--primary">Update entry</button>
                <a href="{{ route('journal.index') }}" class="fj-btn fj-btn--outline">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection

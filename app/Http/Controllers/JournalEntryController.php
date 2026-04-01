<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalEntryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $query = JournalEntry::query()->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $term = '%'.$request->search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term);
            });
        }

        $entries = $query->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('journal.index', [
            'entries' => $entries,
            'moodDefs' => JournalEntry::moodDefinitions(),
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('journal.create', [
            'prefillMood' => $request->query('mood'),
            'moodDefs' => JournalEntry::moodDefinitions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'mood' => ['nullable', 'in:happy,angry,excited,stressed,sad'],
            'entry_date' => ['required', 'date'],
        ]);

        JournalEntry::query()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
            'mood' => $validated['mood'] ?? null,
            'entry_date' => $validated['entry_date'],
        ]);

        return redirect()->route('journal.index')->with('success', 'Journal entry saved successfully.');
    }

    public function edit(JournalEntry $journal): View
    {
        $this->authorizeEntry($journal);

        return view('journal.edit', [
            'journal' => $journal,
            'moodDefs' => JournalEntry::moodDefinitions(),
        ]);
    }

    public function update(Request $request, JournalEntry $journal): RedirectResponse
    {
        $this->authorizeEntry($journal);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'mood' => ['nullable', 'in:happy,angry,excited,stressed,sad'],
            'entry_date' => ['required', 'date'],
        ]);

        $journal->update($validated);

        return redirect()->route('journal.index')->with('success', 'Journal entry updated successfully.');
    }

    public function destroy(JournalEntry $journal): RedirectResponse
    {
        $this->authorizeEntry($journal);

        $journal->delete();

        return redirect()->route('journal.index')->with('success', 'Journal entry deleted successfully.');
    }

    private function authorizeEntry(JournalEntry $journal): void
    {
        if ($journal->user_id !== auth()->id()) {
            abort(403);
        }
    }
}

@extends('layouts.app')

@section('title', 'Dashboard — '.config('app.name'))

@php
    $chartHasData = collect($chartData)->contains(fn ($d) => ($d['entries'] ?? 0) > 0);
    $pieColors = ['#a78bfa', '#f472b6', '#fbbf24', '#34d399', '#60a5fa'];
@endphp

@section('content')
<div class="fj-space-y-6">
    <div class="fj-flex-between">
        <div>
            <div class="fj-text-sm fj-text-muted fj-mb-4">☀️ {{ $greeting }}</div>
            <h1 class="fj-font-serif" style="font-size: 2.25rem; line-height: 1.2; margin: 0 0 0.5rem;">
                How have things been today, {{ $firstName }}?
            </h1>
        </div>
        <div style="width: 3rem; height: 3rem; border-radius: 9999px; background: linear-gradient(135deg, #c084fc 0%, #f472b6 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.25rem; font-weight: 600;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>

    <div class="fj-card fj-gradient-card fj-card--flush fj-card--shadow-lg">
        <div style="padding: 1.5rem;">
            <h2 style="font-size: 1.125rem; font-weight: 500; margin: 0 0 1rem;">How are you feeling?</h2>
            <div class="fj-mood-row">
                @foreach ($moodDefs as $m)
                    <a href="{{ route('journal.create', ['mood' => $m['name']]) }}" class="fj-mood-btn fj-mood-btn--{{ $m['name'] }}">
                        <span style="font-size: 1.5rem;">{{ $m['emoji'] }}</span>
                        <span>{{ $m['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="fj-stats-grid">
        @if ($isAdmin)
            <div class="fj-card fj-card--shadow-lg">
                <div class="fj-stat-card__head">
                    <p class="fj-stat-card__title">Total Users</p>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="fj-stat-card__body">
                    <p class="fj-stat-card__value">{{ $totalUsers }}</p>
                    <p class="fj-stat-card__hint">Registered accounts</p>
                </div>
            </div>
            <div class="fj-card fj-card--shadow-lg">
                <div class="fj-stat-card__head">
                    <p class="fj-stat-card__title">All Entries</p>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#db2777" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <div class="fj-stat-card__body">
                    <p class="fj-stat-card__value">{{ $totalJournalEntries }}</p>
                    <p class="fj-stat-card__hint">Total journal entries</p>
                </div>
            </div>
        @endif

        <div class="fj-card fj-card--shadow-lg">
            <div class="fj-stat-card__head">
                <p class="fj-stat-card__title">My Entries</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div class="fj-stat-card__body">
                <p class="fj-stat-card__value">{{ $userEntriesCount }}</p>
                <p class="fj-stat-card__hint">Your total entries</p>
            </div>
        </div>

        <div class="fj-card fj-card--shadow-lg">
            <div class="fj-stat-card__head">
                <p class="fj-stat-card__title">This Month</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            </div>
            <div class="fj-stat-card__body">
                <p class="fj-stat-card__value">{{ $entriesThisMonth }}</p>
                <p class="fj-stat-card__hint">Entries in {{ $monthName }}</p>
            </div>
        </div>
    </div>

    <div class="fj-dash-grid">
        <div class="fj-stack">
            <div class="fj-card fj-card--shadow-lg">
                <div style="padding: 1rem 1.5rem 0;">
                    <h3 class="fj-font-serif" style="margin: 0; font-size: 1.125rem;">Mood Analysis</h3>
                    <p class="fj-text-sm fj-text-muted fj-mt-1" style="margin: 0.25rem 0 0;">Your emotional journey over the past week</p>
                </div>
                <div style="padding: 1rem 1.5rem 1.5rem;">
                    @if ($chartHasData)
                        <div class="chart-wrap"><canvas id="chartLine"></canvas></div>
                    @else
                        <div class="chart-wrap" style="display: flex; align-items: center; justify-content: center; flex-direction: column; color: #6b7280;">
                            <span style="font-size: 3rem; opacity: 0.5;">📖</span>
                            <p style="margin: 0.5rem 0 0;">No data yet</p>
                            <p class="fj-text-sm">Start journaling to see your trends</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="fj-card fj-card--shadow-lg">
                <div style="padding: 1rem 1.5rem 0;">
                    <h3 class="fj-font-serif" style="margin: 0; font-size: 1.125rem;">Mood Distribution</h3>
                    <p class="fj-text-sm fj-text-muted fj-mt-1" style="margin: 0.25rem 0 0;">Breakdown of your emotions</p>
                </div>
                <div style="padding: 1rem 1.5rem 1.5rem;">
                    @if (count($moodData) > 0)
                        <div class="chart-wrap"><canvas id="chartPie"></canvas></div>
                    @else
                        <div class="chart-wrap" style="display: flex; align-items: center; justify-content: center; flex-direction: column; color: #6b7280;">
                            <span style="font-size: 3rem; opacity: 0.5;">📖</span>
                            <p style="margin: 0.5rem 0 0;">No mood data yet</p>
                            <p class="fj-text-sm">Start adding moods to your entries</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="fj-stack">
            <div class="fj-flex-between" style="align-items: center;">
                <h2 class="fj-font-serif" style="margin: 0; font-size: 1.25rem;">Recent Entries</h2>
                <a href="{{ route('journal.index') }}" class="fj-btn fj-btn--ghost fj-btn--sm">View All</a>
            </div>

            @forelse ($recentEntries as $entry)
                @php
                    $moodKey = $entry->mood ? strtolower($entry->mood) : null;
                    $def = $moodKey ? collect($moodDefs)->firstWhere('name', $moodKey) : null;
                @endphp
                <a href="{{ route('journal.edit', $entry) }}" class="fj-card" style="text-decoration: none; color: inherit; display: block; transition: box-shadow 0.15s;">
                    <div style="padding: 1rem;">
                        <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                            <span style="font-size: 1.875rem;">{{ $def ? $def['emoji'] : '📝' }}</span>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.25rem;">
                                    <span class="fj-text-xs fj-text-muted">{{ $entry->entry_date->format('d M Y') }}</span>
                                    @if ($def)
                                        <span class="{{ $def['chip'] }}">{{ $entry->mood }}</span>
                                    @endif
                                </div>
                                <div class="fj-line-clamp-1" style="font-weight: 500;">{{ $entry->title }}</div>
                                <p class="fj-text-sm fj-text-muted fj-line-clamp-2 fj-mt-1" style="margin: 0.25rem 0 0;">{{ $entry->content }}</p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" style="flex-shrink: 0;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="fj-card" style="text-align: center; padding: 3rem 1rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
                    <h3 style="margin: 0 0 0.5rem; font-weight: 500;">No entries yet</h3>
                    <p class="fj-text-sm fj-text-muted fj-mb-4">Start your journaling journey</p>
                    <a href="{{ route('journal.create') }}" class="fj-btn fj-btn--primary fj-btn--sm">Create Entry</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(function () {
    const chartData = @json($chartData);
    const moodData = @json($moodData);
    const pieColors = @json($pieColors);
    const chartHasData = chartData.some(function (d) { return d.entries > 0; });
    const lineEl = document.getElementById('chartLine');
    const pieEl = document.getElementById('chartPie');
    if (typeof Chart === 'undefined') return;

    if (chartHasData && lineEl) {
        new Chart(lineEl, {
            type: 'line',
            data: {
                labels: chartData.map(function (d) { return d.name; }),
                datasets: [{
                    label: 'Entries',
                    data: chartData.map(function (d) { return d.entries; }),
                    fill: false,
                    borderColor: '#5b9aa8',
                    borderWidth: 3,
                    tension: 0.2,
                    pointRadius: 5,
                    pointBackgroundColor: '#5b9aa8'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (moodData.length > 0 && pieEl) {
        new Chart(pieEl, {
            type: 'pie',
            data: {
                labels: moodData.map(function (d) { return d.name; }),
                datasets: [{
                    data: moodData.map(function (d) { return d.value; }),
                    backgroundColor: moodData.map(function (_, i) { return pieColors[i % pieColors.length]; })
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total ? ((ctx.raw / total) * 100).toFixed(0) : 0;
                                return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
})();
</script>
@endpush

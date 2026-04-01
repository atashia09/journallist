<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->is_admin;

        $totalUsers = User::query()->count();
        $totalJournalEntries = JournalEntry::query()->count();

        $userEntries = JournalEntry::query()->where('user_id', $user->id)->get();

        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $entriesThisMonth = $userEntries->filter(function (JournalEntry $e) use ($monthStart, $monthEnd) {
            $d = $e->entry_date->copy()->startOfDay();

            return $d->between($monthStart, $monthEnd);
        })->count();

        $last7Days = collect(range(0, 6))->map(function ($i) {
            return Carbon::today()->subDays(6 - $i);
        });

        $chartData = $last7Days->map(function (Carbon $date) use ($userEntries) {
            $dateStr = $date->format('Y-m-d');
            $count = $userEntries->filter(fn (JournalEntry $e) => $e->entry_date->toDateString() === $dateStr)->count();

            return [
                'name' => $date->format('D'),
                'entries' => $count,
            ];
        })->values()->all();

        $moodCounts = $userEntries->filter(fn (JournalEntry $e) => filled($e->mood))
            ->groupBy('mood')
            ->map->count();

        $moodData = $moodCounts->map(function ($value, $name) {
            return [
                'name' => ucfirst((string) $name),
                'value' => (int) $value,
            ];
        })->values()->all();

        $recentEntries = JournalEntry::query()
            ->where('user_id', $user->id)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $firstName = explode(' ', $user->name)[0];

        $hour = (int) $now->format('G');
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');

        return view('dashboard', [
            'greeting' => $greeting,
            'isAdmin' => $isAdmin,
            'totalUsers' => $totalUsers,
            'totalJournalEntries' => $totalJournalEntries,
            'userEntriesCount' => $userEntries->count(),
            'entriesThisMonth' => $entriesThisMonth,
            'chartData' => $chartData,
            'moodData' => $moodData,
            'recentEntries' => $recentEntries,
            'firstName' => $firstName,
            'monthName' => $now->format('F'),
            'moodDefs' => JournalEntry::moodDefinitions(),
        ]);
    }
}

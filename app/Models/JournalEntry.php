<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    /**
     * Mood keys match Figma Make design (lowercase storage).
     *
     * @return array<int, array{name: string, label: string, emoji: string, chip: string}>
     */
    public static function moodDefinitions(): array
    {
        return [
            ['name' => 'happy', 'label' => 'Happy', 'emoji' => '😊', 'chip' => 'fj-mood-chip fj-mood-chip--happy'],
            ['name' => 'angry', 'label' => 'Angry', 'emoji' => '😠', 'chip' => 'fj-mood-chip fj-mood-chip--angry'],
            ['name' => 'excited', 'label' => 'Excited', 'emoji' => '🤩', 'chip' => 'fj-mood-chip fj-mood-chip--excited'],
            ['name' => 'stressed', 'label' => 'Stressed', 'emoji' => '😰', 'chip' => 'fj-mood-chip fj-mood-chip--stressed'],
            ['name' => 'sad', 'label' => 'Sad', 'emoji' => '😢', 'chip' => 'fj-mood-chip fj-mood-chip--sad'],
        ];
    }

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'mood',
        'entry_date',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

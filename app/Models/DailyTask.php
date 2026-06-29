<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class DailyTask extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'color',
        'scheduled_time',
        'streak',
        'last_completed_on',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_time' => 'datetime:H:i',
            'last_completed_on' => 'date',
        ];
    }

    public function getDoneTodayAttribute(): bool
    {
        return $this->last_completed_on?->isToday() ?? false;
    }

    /**
     * Toggle today's completion, maintaining the streak.
     */
    public function toggleToday(): void
    {
        if ($this->done_today) {
            // Undo today's completion.
            $this->streak = max(0, $this->streak - 1);
            $this->last_completed_on = null;
        } else {
            $yesterday = Carbon::yesterday()->toDateString();
            $continues = $this->last_completed_on?->toDateString() === $yesterday;
            $this->streak = $continues ? $this->streak + 1 : 1;
            $this->last_completed_on = today();
        }

        $this->save();
    }
}

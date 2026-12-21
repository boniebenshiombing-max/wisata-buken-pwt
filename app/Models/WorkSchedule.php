<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'date', 'shift', 'start_time', 'end_time', 'area', 'notes', 'created_by',
])]
class WorkSchedule extends Model
{
    public const SHIFTS = ['pagi', 'siang', 'malam'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shiftLabel(): string
    {
        return match ($this->shift) {
            'pagi' => 'Pagi',
            'siang' => 'Siang',
            'malam' => 'Malam',
            default => ucfirst($this->shift),
        };
    }

    public function timeRange(): string
    {
        return substr($this->start_time, 0, 5).' - '.substr($this->end_time, 0, 5);
    }
}

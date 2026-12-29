<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingWeek extends Model
{
    protected $fillable = [
        'user_id',
        'week_number',
        'is_completed',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'week_number' => 'integer',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

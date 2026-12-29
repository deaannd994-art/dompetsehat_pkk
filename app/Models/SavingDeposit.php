<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingDeposit extends Model
{
    protected $fillable = [
        'user_id',
        'pkk_group_id',
        'week_number',
        'amount',
        'deposited_at',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'week_number' => 'integer',
            'amount' => 'integer',
            'deposited_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pkkGroup(): BelongsTo
    {
        return $this->belongsTo(PkkGroup::class);
    }
}

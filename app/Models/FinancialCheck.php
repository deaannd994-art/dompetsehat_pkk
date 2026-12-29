<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialCheck extends Model
{
    protected $fillable = [
        'user_id',
        'income',
        'needs',
        'debt',
        'remain',
        'needs_pct',
        'debt_pct',
        'remain_pct',
        'score',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'income' => 'integer',
            'needs' => 'integer',
            'debt' => 'integer',
            'remain' => 'integer',
            'needs_pct' => 'integer',
            'debt_pct' => 'integer',
            'remain_pct' => 'integer',
            'score' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

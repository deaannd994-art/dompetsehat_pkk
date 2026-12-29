<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanSimulation extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'months',
        'loan_type',
        'admin_cut',
        'interest_total',
        'net_received',
        'total_repay',
        'evaporated_amount',
        'evaporated_pct',
        'monthly_pay',
        'rice_kg',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'months' => 'integer',
            'admin_cut' => 'integer',
            'interest_total' => 'integer',
            'net_received' => 'integer',
            'total_repay' => 'integer',
            'evaporated_amount' => 'integer',
            'evaporated_pct' => 'integer',
            'monthly_pay' => 'integer',
            'rice_kg' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PkkGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'target_amount',
        'seed_amount',
        'seed_active_members',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'integer',
            'seed_amount' => 'integer',
            'seed_active_members' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function savingDeposits(): HasMany
    {
        return $this->hasMany(SavingDeposit::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(PkkAnnouncement::class);
    }

    public function totalCollected(): int
    {
        $depositsSum = (int) ($this->attributes['deposits_sum_amount'] ?? $this->savingDeposits()->sum('amount'));

        return (int) $this->seed_amount + $depositsSum;
    }

    public function progressPercent(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->totalCollected() / $this->target_amount) * 100));
    }

    public function activeMemberCount(): int
    {
        $registeredCount = (int) ($this->attributes['active_depositors_count'] ?? $this->savingDeposits()->distinct('user_id')->count('user_id'));

        return (int) $this->seed_active_members + $registeredCount;
    }
}

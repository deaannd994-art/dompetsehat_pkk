<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'pkk_group_id',
        'name',
        'phone',
        'phone_display',
        'pin',
        'role',
        'weekly_target',
        'agreed_at',
        'shared_wa_at',
    ];

    protected $hidden = [
        'pin',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'pin' => 'hashed',
            'weekly_target' => 'integer',
            'agreed_at' => 'datetime',
            'shared_wa_at' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'pin';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->pin;
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
            $initials = '';
            foreach (array_slice($words, 0, 2) as $word) {
                $clean = preg_replace('/[^A-Za-z]/', '', $word) ?? '';
                if ($clean !== '') {
                    $initials .= strtoupper(substr($clean, 0, 1));
                }
            }

            return $initials !== '' ? $initials : 'IB';
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function pkkGroup(): BelongsTo
    {
        return $this->belongsTo(PkkGroup::class);
    }

    public function financialChecks(): HasMany
    {
        return $this->hasMany(FinancialCheck::class);
    }

    public function latestFinancialCheck(): HasOne
    {
        return $this->hasOne(FinancialCheck::class)->latestOfMany();
    }

    public function loanSimulations(): HasMany
    {
        return $this->hasMany(LoanSimulation::class);
    }

    public function latestLoanSimulation(): HasOne
    {
        return $this->hasOne(LoanSimulation::class)->latestOfMany();
    }

    public function savingWeeks(): HasMany
    {
        return $this->hasMany(SavingWeek::class);
    }

    public function savingDeposits(): HasMany
    {
        return $this->hasMany(SavingDeposit::class);
    }
}

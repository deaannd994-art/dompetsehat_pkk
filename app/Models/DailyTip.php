<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyTip extends Model
{
    protected $fillable = [
        'tag',
        'title',
        'body',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}

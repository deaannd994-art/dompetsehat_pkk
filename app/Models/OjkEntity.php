<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OjkEntity extends Model
{
    protected $fillable = [
        'name',
        'normalized_name',
        'category',
        'status',
        'description',
        'is_verified_demo',
    ];

    protected function casts(): array
    {
        return [
            'is_verified_demo' => 'boolean',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkkAnnouncement extends Model
{
    protected $fillable = [
        'pkk_group_id',
        'emoji',
        'title',
        'body',
        'tone',
        'event_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function pkkGroup(): BelongsTo
    {
        return $this->belongsTo(PkkGroup::class);
    }
}

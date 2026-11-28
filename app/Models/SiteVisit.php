<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    protected $fillable = [
        'visitor_key',
        'ip',
        'path',
        'method',
        'status',
        'referrer',
        'user_agent',
        'device',
        'country',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
            'status' => 'integer',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisitorDay extends Model
{
    protected $fillable = [
        'visitor_key',
        'visit_date',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
        ];
    }
}

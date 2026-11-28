<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteDailyStat extends Model
{
    protected $fillable = [
        'visit_date',
        'page_views',
        'unique_visitors',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'page_views' => 'integer',
            'unique_visitors' => 'integer',
        ];
    }

    public static function totalPageViews(): int
    {
        return (int) static::remember('site_stats.total_page_views', 60, function () {
            return (int) static::query()->sum('page_views');
        });
    }

    public static function totalUniqueVisitors(): int
    {
        return (int) static::remember('site_stats.total_unique_visitors', 60, function () {
            return (int) SiteVisitorDay::query()->select('visitor_key')->distinct()->count();
        });
    }

    public static function clearStatCache(): void
    {
        foreach ([
            'site_stats.total_page_views',
            'site_stats.total_unique_visitors',
            'site_stats.today',
            'site_stats.week_views',
        ] as $key) {
            try {
                Cache::forget($key);
            } catch (\Throwable) {
                // Ignore cache backend permission issues.
            }
        }
    }

    /**
     * @template T
     * @param  callable(): T  $callback
     * @return T
     */
    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        try {
            return Cache::remember($key, $ttl, $callback);
        } catch (\Throwable) {
            return $callback();
        }
    }
}

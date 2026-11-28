<?php

namespace App\Filament\Widgets;

use App\Models\SiteDailyStat;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisitorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = now()->toDateString();

        $todayStat = SiteDailyStat::remember('site_stats.today', 30, function () use ($today) {
            $row = SiteDailyStat::query()->whereDate('visit_date', $today)->first();

            return [
                'page_views' => (int) ($row?->page_views ?? 0),
                'unique_visitors' => (int) ($row?->unique_visitors ?? 0),
            ];
        });

        // Guard against a previously cached Eloquent model.
        if (! is_array($todayStat)) {
            SiteDailyStat::clearStatCache();
            $todayStat = [
                'page_views' => 0,
                'unique_visitors' => 0,
            ];
        }

        $weekViews = (int) SiteDailyStat::remember('site_stats.week_views', 60, function () {
            return (int) SiteDailyStat::query()
                ->where('visit_date', '>=', now()->subDays(6)->toDateString())
                ->sum('page_views');
        });

        $totalViews = SiteDailyStat::totalPageViews();
        $totalUniques = SiteDailyStat::totalUniqueVisitors();
        $todayViews = (int) ($todayStat['page_views'] ?? 0);
        $todayUniques = (int) ($todayStat['unique_visitors'] ?? 0);

        return [
            Stat::make('Visitors today', (string) $todayUniques)
                ->description($todayViews.' page views today')
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary'),
            Stat::make('Last 7 days', (string) $weekViews)
                ->description('Page views this week')
                ->color('info'),
            Stat::make('All-time views', number_format($totalViews))
                ->description(number_format($totalUniques).' unique visitors')
                ->color('success'),
        ];
    }
}

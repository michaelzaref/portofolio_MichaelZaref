<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $total = ContactMessage::query()->count();
        $unread = ContactMessage::query()->unread()->count();
        $week = ContactMessage::query()
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        return [
            Stat::make('Unread messages', (string) $unread)
                ->description($unread === 0 ? 'Inbox clear' : 'Needs attention')
                ->descriptionIcon($unread === 0 ? 'heroicon-m-check-circle' : 'heroicon-m-envelope')
                ->color($unread === 0 ? 'success' : 'warning'),
            Stat::make('Total messages', (string) $total)
                ->description('All contact submissions')
                ->color('primary'),
            Stat::make('Last 7 days', (string) $week)
                ->description('New inquiries this week')
                ->color('info'),
        ];
    }
}

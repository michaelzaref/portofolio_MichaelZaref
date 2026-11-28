<?php

namespace App\Filament\Resources\SiteVisits\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteVisitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('visited_at', 'desc')
            ->columns([
                TextColumn::make('visited_at')
                    ->label('When')
                    ->dateTime('M j, H:i')
                    ->sortable(),
                TextColumn::make('ip')
                    ->label('IP')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),
                TextColumn::make('path')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('device')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'mobile' => 'info',
                        'tablet' => 'warning',
                        'desktop' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('referrer')
                    ->label('From')
                    ->limit(36)
                    ->toggleable()
                    ->placeholder('direct'),
                TextColumn::make('user_agent')
                    ->label('Browser')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('device')
                    ->options([
                        'desktop' => 'Desktop',
                        'mobile' => 'Mobile',
                        'tablet' => 'Tablet',
                        'unknown' => 'Unknown',
                    ]),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

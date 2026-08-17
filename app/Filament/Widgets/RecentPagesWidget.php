<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentPagesWidget extends BaseWidget
{
    protected static ?int $sort = 5;
    protected static ?string $heading = 'Recently Updated Pages';
    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Page::query()->latest('updated_at')->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Page'),
                Tables\Columns\TextColumn::make('updated_by')->label('Updated By'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y h:i A'),
            ])
            ->paginated(false);
    }
}

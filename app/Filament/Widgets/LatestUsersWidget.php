<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;

class LatestUsersWidget extends BaseWidget
{
    protected static ?string $heading = 'أحدث المستخدمين';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::where('id', '!=', 1)->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('الاسم'),
                TextColumn::make('email')
                    ->label('البريد الإلكتروني'),
                TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ]);
    }
}

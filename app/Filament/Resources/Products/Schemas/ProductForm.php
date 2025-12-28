<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم الجائزة')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                    
                Textarea::make('description')
                    ->label('وصف الجائزة')
                    ->rows(3)
                    ->columnSpanFull(),
                    
                FileUpload::make('image_url')
                    ->label('صورة الجائزة')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->visibility('public')
                    ->imageEditor()
                    ->columnSpanFull(),
                    
                TextInput::make('price_points')
                    ->label('النقاط المطلوبة')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->suffix('نقطة'),
                    
                TextInput::make('stock')
                    ->label('الكمية المتاحة')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->suffix('قطعة'),
            ]);
    }
}

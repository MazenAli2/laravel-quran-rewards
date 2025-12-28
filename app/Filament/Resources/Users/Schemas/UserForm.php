<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('الاسم'),
                TextInput::make('points')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('النقاط')
                    ->disabled(fn ($get) => ! in_array(\Spatie\Permission\Models\Role::where('name', 'user')->value('id'), $get('roles') ?? [])),
                \Filament\Forms\Components\Select::make('roles')
                    ->label('الدور (الصلاحيات)')
                    ->relationship('roles', 'name', fn ($query) => $query->whereIn('name', ['super_admin', 'moderator', 'user']))
                    ->getOptionLabelFromRecordUsing(fn ($record) => match ($record->name) {
                        'super_admin' => 'Admin (المدير)',
                        'moderator' => 'Moderator (المشرف)',
                        'user' => 'Student (الطالب)',
                        default => $record->name,
                    })
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required()
                    ->hidden(fn (string $operation, ?\Illuminate\Database\Eloquent\Model $record): bool => 
                         $operation === 'edit' && $record && $record->id === 1 && auth()->user()->id === 1
                    )
                    ->columnSpanFull(),
                TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->minLength(3)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->label('كلمة المرور')
                    ->validationMessages([
                        'required' => 'حقل كلمة المرور مطلوب.',
                        'min' => 'يجب أن تكون كلمة المرور 3 أحرف على الأقل.',
                    ]),
            ]);
    }
}

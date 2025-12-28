<?php

namespace App\Filament\Resources\Rewards;

use App\Filament\Resources\Rewards\Pages\CreateReward;
use App\Filament\Resources\Rewards\Pages\EditReward;
use App\Filament\Resources\Rewards\Pages\ListRewards;
use App\Filament\Resources\Rewards\Schemas\RewardForm;
use App\Filament\Resources\Rewards\Tables\RewardsTable;
use App\Models\Reward;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RewardResource extends Resource
{
    protected static ?string $model = Reward::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'description';

    public static function getModelLabel(): string
    {
        return 'معاملة المكافأة';
    }

    public static function getPluralModelLabel(): string
    {
        return 'سجلات المكافآت';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                 \Filament\Forms\Components\Select::make('user_id')
                    ->label('الطالب')
                    ->relationship('user', 'name', fn ($query) => 
                        $query->whereDoesntHave('roles', function ($q) {
                            $q->whereIn('name', ['super_admin', 'moderator']);
                        })
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب اختيار الطالب أولاً.',
                    ])
                    ->rules([
                        function () {
                            return function (string $attribute, $value, \Closure $fail) {
                                $user = \App\Models\User::find($value);
                                if ($user && $user->hasRole(['super_admin', 'moderator'])) {
                                    $fail('لا يمكن إضافة مكافآت للمديرين أو المشرفين.');
                                }
                            };
                        },
                    ])
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('points')
                    ->label('النقاط الممنوحة')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->placeholder('أدخل عدد النقاط (رقم موجب)'),
                \Filament\Forms\Components\TextInput::make('description')
                    ->label('وصف الإنجاز/المكافأة')
                    ->maxLength(255)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم المستخدم')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('description')
                    ->label('الوصف'),
                \Filament\Tables\Columns\TextColumn::make('points')
                    ->label('النقاط الممنوحة')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ المنح')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRewards::route('/'),
            'create' => CreateReward::route('/create'),
            'edit' => EditReward::route('/{record}/edit'),
        ];
    }

    // Helper function to check for the allowed roles
    protected static function canManageRewards(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'moderator']);
    }

    public static function canViewAny(): bool
    {
        return self::canManageRewards();
    }

    public static function canCreate(): bool
    {
        return self::canManageRewards();
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return self::canManageRewards();
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return self::canManageRewards();
    }

    // Hide the entire resource from the sidebar if the user can't manage it
    public static function shouldRegisterNavigation(): bool
    {
        return self::canManageRewards();
    }
}

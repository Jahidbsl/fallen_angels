<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BooleanColumn;

use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('code')->required()->unique(),
                Select::make('type')
                    ->options(['fixed' => 'Fixed', 'percent' => 'Percent'])
                    ->required(),
                TextInput::make('value')->numeric()->required(),
                DateTimePicker::make('start_at')->required(),
                DateTimePicker::make('end_at')->required(),
                TextInput::make('usage_limit')->numeric()->default(0),
                Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Coupon Code
                TextColumn::make('code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),

                // Type (Fixed / Percent)
                TextColumn::make('type')
                    ->label('Type')
                    ->sortable()
                    ->formatStateUsing(fn($state) => ucfirst($state)),

                // Value
                TextColumn::make('value')
                    ->label('Value')
                    ->sortable()
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->type === 'percent' ? $state . '%' : '$' . $state
                    ),

                // Usage Limit
                TextColumn::make('usage_limit')
                    ->label('Usage Limit')
                    ->sortable(),

                // Active
                BooleanColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                // Start At
                TextColumn::make('start_at')
                    ->label('Start At')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                // End At
                TextColumn::make('end_at')
                    ->label('End At')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                // Created At
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}

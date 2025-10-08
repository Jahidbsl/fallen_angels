<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfferResource\Pages;
use App\Filament\Resources\OfferResource\RelationManagers;
use App\Models\Offer;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OfferResource extends Resource
{
    protected static ?string $model = Offer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required(),
                Select::make('type')->options(['fixed' => 'Fixed', 'percent' => 'Percent'])->required(),
                TextInput::make('value')->numeric()->required(),
                DateTimePicker::make('start_at'),
                DateTimePicker::make('end_at'),
                Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Product Name (relation)
                TextColumn::make('product.name')
                    ->label('Product')
                    ->sortable()
                    ->searchable(),

                // Offer Type
                TextColumn::make('type')
                    ->label('Type')
                    ->sortable(),

                // Offer Value
                TextColumn::make('value')
                    ->label('Value')
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->type === 'percent' ? $state . '%' : '$' . $state
                    )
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

                // Is Active
                BooleanColumn::make('is_active')
                    ->label('Active')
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
            'index' => Pages\ListOffers::route('/'),
            'create' => Pages\CreateOffer::route('/create'),
            'edit' => Pages\EditOffer::route('/{record}/edit'),
        ];
    }
}

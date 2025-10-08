<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Filament\Resources\OrderResource\RelationManagers\AddressRelationManager;

use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Number;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('OrderTabs')
                    ->tabs([
                        Tab::make('Order Information')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Select::make('user_id')
                                    ->label('Customer')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Select::make('Payment_method')
                                    ->options([
                                        'stripe' => 'stripe',
                                        'cod' => 'Cash on Delivary'
                                    ])
                                    ->required(),
                                Select::make('Payment_status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'paid' => 'Paid',
                                        'failed' => 'Failed'
                                    ])
                                    ->default('pending')
                                    ->required(),
                                Select::make('currency')
                                    ->options([
                                        'inr' => 'INR',
                                        'usd' => 'USD',
                                        'eur' => 'EUR',
                                        'gbp' => 'GBP'
                                    ])
                                    ->default('inr')
                                    ->required(),
                                Select::make('shipping_method')
                                    ->options([
                                        'fedex' => 'FedEx',
                                        'ups' => 'UPS',
                                        'dhl' => 'DHL',
                                        'usps' => 'USPS'
                                    ]),
                                Textarea::make('notes')
                                    ->columnSpanFull(),


                                ToggleButtons::make('status')
                                    ->inline()
                                    ->default('new')
                                    ->required()
                                    ->columnSpanFull()
                                    ->options([
                                        'new' => 'New',
                                        'processing' => 'Processing',
                                        'shipped' => 'Shipped',
                                        'delivered' => 'Delivered',
                                        'canceled' => 'Cancelled',
                                    ])->colors([
                                        'new' => 'info',
                                        'processing' => 'warning',
                                        'shipped' => 'info',
                                        'delivered' => 'success',
                                        'canceled' => 'danger',
                                    ])
                                    ->icons([
                                        'new'       => 'heroicon-m-sparkles',
                                        'processing' => 'heroicon-m-arrow-path',
                                        'shipped'   => 'heroicon-m-truck',
                                        'delivered' => 'heroicon-m-check-badge',
                                        'canceled' => 'heroicon-m-x-circle',
                                    ])


                            ])->columns(2),
                        Tab::make('Order Items')
                            ->icon('heroicon-o-circle-stack')

                            ->schema([
                                Repeater::make('orderItems')
                                    ->relationship()
                                    ->schema([
                                        Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->distinct()
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                            ->reactive()
                                            ->afterStateUpdated(
                                                fn($state, Set $set) =>
                                                $set('unit_amount', Product::find($state)?->price ?? 0)
                                            )
                                            ->afterStateUpdated(
                                                fn($state, Set $set) =>
                                                $set('total_amount', Product::find($state)?->price ?? 0)
                                            ),

                                        TextInput::make('quantity')
                                            ->numeric()
                                            ->required()
                                            ->default(1)
                                            ->minValue(1)
                                            ->reactive()
                                            ->afterStateUpdated(fn($state, Set $set, Get $get) => $set('total_amount', $state * $get('unit_amount'))),
                                        TextInput::make('unit_amount')
                                            ->numeric()
                                            ->required()
                                            ->disabled()
                                            ->dehydrated(),
                                        TextInput::make('total_amount')
                                            ->numeric()
                                            ->required()
                                            ->dehydrated(),




                                    ]),
                                Placeholder::make('grand_total_placeholder')
                                    ->label('Grand Total')
                                    ->content(function (Get $get, Set $set) {
                                        $total = 0;

                                        $repeaters = $get('orderItems') ?? [];

                                        foreach ($repeaters as $key => $repeater) {
                                            $total += $get("orderItems.{$key}.total_amount") ?? 0;
                                        }
                                        $set('grand_total', $total);
                                        return Number::currency($total, 'INR');
                                    }),
                                Hidden::make('grand_total')
                                    ->default(0),
                            ])
                    ])->columnSpanFull(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Customer')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('grand_total')
                    ->numeric()
                    ->sortable()
                    ->money('INR'),
                TextColumn::make('payment_method')

                    ->sortable()
                    ->searchable(),
                TextColumn::make('payment_status')

                    ->sortable()
                    ->searchable(),
                TextColumn::make('currency')

                    ->sortable()
                    ->searchable(),
                TextColumn::make('shipping_method')

                    ->sortable()
                    ->searchable(),
                SelectColumn::make('status')
                    ->options([
                        'new' => 'New',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                        'canceled' => 'Cancelled',
                    ])->searchable()
                    ->sortable(),
                TextColumn::make('create_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),


            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),

               
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            AddressRelationManager::class
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return static::getModel()::count() > 10 ? 'success' : 'danger';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}

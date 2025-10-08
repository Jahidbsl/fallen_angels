<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Set;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?int $navigationSort = 4;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('ProductTabs')
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                                TextInput::make('slug')
                                    ->required()

                                    ->maxLength(255)
                                    ->disabled()
                                    ->dehydrated()
                                    ->unique(Product::class, 'slug', ignoreRecord: true),
                                MarkdownEditor::make('description')
                                    ->columnSpanFull()
                                    ->fileAttachmentsDirectory('products'),
                            ])->columns(2),

                        Tab::make('Media')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                FileUpload::make('images')
                                    ->multiple()
                                    ->reorderable()
                                    ->directory('products')
                                    ->maxFiles(5),
                            ]),

                        Tab::make('Pricing')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                TextInput::make('price')
                                    ->numeric()
                                    ->required()
                                    ->prefix('USD'),
                                TextInput::make('compare_at_price')
                                    ->numeric()
                                    ->prefix('USD')
                                    ->label('Compare at Price'),

                            ])->columns(2),

                        // Inventory Tab
                        Tab::make('Inventory')
                            ->icon('heroicon-o-archive-box')
                            ->schema([
                                TextInput::make('stock')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                Toggle::make('has_variants')
                                    ->label('Has Variants')
                                    ->live(),

                                Fieldset::make('Dimensions (cm)')
                                    ->schema([
                                        TextInput::make('weight')
                                            ->numeric()
                                            ->suffix('kg'),
                                        TextInput::make('height')
                                            ->numeric()
                                            ->suffix('cm'),
                                        TextInput::make('width')
                                            ->numeric()
                                            ->suffix('cm'),
                                        TextInput::make('length')
                                            ->numeric()
                                            ->suffix('cm'),
                                    ])->columns(2),
                            ])->columns(2),

                        // Variants Tab
                        Tab::make('Variants')
                            ->icon('heroicon-o-squares-2x2')
                            ->visible(fn($get) => $get('has_variants') === true)
                            ->schema([
                                Repeater::make('variants')
                                    ->label('Product Variants')
                                    ->schema([
                                        Section::make('Variant Details')
                                            ->schema([
                                                TextInput::make('barcode')
                                                    ->label('Barcode')
                                                    ->maxLength(255),

                                                KeyValue::make('attributes')
                                                    ->label('Attributes')
                                                    ->keyLabel('Attribute')
                                                    ->valueLabel('Value'),

                                                Fieldset::make('Pricing & Inventory')
                                                    ->schema([
                                                        TextInput::make('price')
                                                            ->numeric()
                                                            ->required()
                                                            ->prefix('USD'),
                                                        TextInput::make('compare_at_price')
                                                            ->numeric()
                                                            ->prefix('USD'),
                                                        TextInput::make('stock')
                                                            ->numeric()
                                                            ->required(),
                                                    ])->columns(2),

                                                FileUpload::make('image')
                                                    ->image()
                                                    ->directory('products/variants'),
                                            ]),
                                    ])
                                    ->addActionLabel('Add Variant'),
                            ])->columns(1),


                        Tab::make('SEO')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                TextInput::make('meta_title'),
                                TextInput::make('meta_description'),
                                TextInput::make('meta_keywords'),
                            ])->columns(1),

                        Tab::make('Status')
                            ->icon('heroicon-o-check-circle')
                            ->schema([
                                Select::make('category_id')
                                    ->required()
                                    ->searchable()
                                    ->relationship('category', 'name')
                                    ->preload(),
                                Select::make('brand_id')
                                    ->required()
                                    ->searchable()
                                    ->relationship('brand', 'name')
                                    ->preload(),
                                Toggle::make('is_active')->default(true),
                                Toggle::make('featured')->default(false),
                                Toggle::make('in_stock')->default(true),
                                Toggle::make('on_sale')->default(false),
                            ])->columns(2),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('brand.name')
                    ->label('Brand')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\IconColumn::make('featured')->boolean(),
                Tables\Columns\IconColumn::make('in_stock')->boolean(),
                Tables\Columns\IconColumn::make('on_sale')->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name'),
                SelectFilter::make('brand')
                    ->relationship('brand', 'name')
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}

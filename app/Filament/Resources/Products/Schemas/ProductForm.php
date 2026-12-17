<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\AgeGroup;
use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Filament\Support\MoneyInput;
use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)->columnSpan(['lg' => 2])->schema([
                    Section::make('Photos')
                        ->description('First photo is the cover. Daylight, plain background, show any flaws. Drag to reorder.')
                        ->schema([
                            Repeater::make('images')
                                ->hiddenLabel()
                                ->relationship()
                                ->orderColumn('sort_order')
                                ->reorderable()
                                ->grid(['default' => 2, 'md' => 3])
                                ->addActionLabel('Add photo')
                                ->maxItems(8)
                                ->simple(
                                    FileUpload::make('path')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('products')
                                        ->maxSize(8192)
                                        ->required(),
                                ),
                        ]),

                    Section::make('About the item')->columns(2)->schema([
                        TextInput::make('title')->required()->maxLength(120)->columnSpanFull()
                            ->placeholder('E.g. Floral Midi Wrap Dress'),
                        Select::make('category_id')
                            ->label('Category')
                            ->required()
                            ->searchable()
                            ->options(fn () => Category::with('parent')->whereNotNull('parent_id')->orderBy('parent_id')->orderBy('sort_order')->get()
                                ->groupBy(fn ($c) => $c->parent->name)
                                ->map(fn ($group) => $group->pluck('name', 'id'))
                                ->toArray()),
                        Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([TextInput::make('name')->required()]),
                        Textarea::make('description')->rows(5)->columnSpanFull()
                            ->helperText('Fabric feel, fit, how it was used. Honest and friendly.'),
                        Select::make('condition')->options(Condition::class)->required(),
                        TextInput::make('size')->maxLength(30)->placeholder('S, M, UK 10, 3-4Y…'),
                        Textarea::make('flaws')->rows(2)->columnSpanFull()
                            ->label('Flaws (shown clearly to buyers)')
                            ->placeholder('E.g. tiny mark on left sleeve, see photo 4'),
                        Select::make('age_group')->label('Who is it for')->options(AgeGroup::class),
                        TextInput::make('colour')->maxLength(40),
                        TextInput::make('material')->maxLength(80),
                    ]),
                ]),

                Grid::make(1)->columnSpan(['lg' => 1])->schema([
                    Section::make('Status')->schema([
                        Select::make('status')->options(ProductStatus::class)->required()->default(ProductStatus::Active->value)
                            ->helperText('Active = for sale. Sold items stay visible marked “Sold”.'),
                        Toggle::make('is_featured')->label("Show in “Eleana's picks”"),
                        DateTimePicker::make('published_at')->label('Goes live')->default(now())->native(false),
                        Textarea::make('review_note')->label('Note to seller')->rows(2)
                            ->visible(fn ($record) => $record?->seller_id !== null),
                    ]),
                    Section::make('Price')->schema([
                        MoneyInput::make('price')->label('Selling price')->required(),
                        MoneyInput::make('original_price')->label('Original retail price (optional)')
                            ->helperText('Shows the saving, e.g. “−72%”.'),
                        TextInput::make('weight_grams')->label('Parcel weight')->numeric()->suffix('g')->default(500)->required()
                            ->helperText('Used for shipping. A dress ≈ 300–500 g.'),
                    ]),
                    Section::make('Owner')->schema([
                        Select::make('seller_id')
                            ->label('Seller')
                            ->relationship('seller', 'name', fn ($query) => $query->whereHas('sellerProfile'))
                            ->searchable()
                            ->placeholder('EK Preloved stock')
                            ->helperText('Leave empty for your own stock.'),
                        TextInput::make('sku')->label('SKU / tag no.')->maxLength(40),
                    ]),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\CategoryType;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->required()->maxLength(60),
                Select::make('parent_id')->label('Inside')->placeholder('— Top level (Women, Men, Kids…)')
                    ->options(fn (?Category $record) => Category::whereNull('parent_id')->whereKeyNot($record?->id)->pluck('name', 'id')),
                Select::make('type')->options(CategoryType::class)->required()->default('clothing'),
                TextInput::make('sort_order')->label('Order in menu')->numeric()->default(0),
                Textarea::make('description')->rows(2)->columnSpanFull(),
                FileUpload::make('image_path')->label('Image (homepage tile)')->image()->disk('public')->directory('categories')->columnSpanFull(),
                Toggle::make('is_active')->label('Show in shop')->default(true),
                Toggle::make('is_featured')->label('Show on homepage'),
            ]),
        ]);
    }
}

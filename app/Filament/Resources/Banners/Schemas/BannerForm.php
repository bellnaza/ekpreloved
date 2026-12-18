<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(80)->placeholder('Raya collection is here'),
                TextInput::make('subtitle')->maxLength(140),
                FileUpload::make('image_path')->label('Image')->image()->imageEditor()->disk('public')->directory('banners')->columnSpanFull()
                    ->helperText('Shows on the home page, under the top section. Wide photo, at least 1600 × 900 px; text sits on the left, so keep the subject on the right.'),
                TextInput::make('cta_label')->label('Button text')->maxLength(30)->placeholder('Shop now'),
                TextInput::make('cta_url')->label('Button link')->placeholder('/shop/women'),
                DateTimePicker::make('starts_at')->label('Show from')->native(false),
                DateTimePicker::make('ends_at')->label('Hide after')->native(false),
                TextInput::make('sort_order')->numeric()->default(0),
                Toggle::make('is_active')->default(true)->inline(false),
            ]),
        ]);
    }
}

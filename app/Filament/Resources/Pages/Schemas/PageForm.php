<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(['lg' => 2])->schema([
                TextInput::make('title')->required()->maxLength(100),
                RichEditor::make('body')->label('Text')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['table'], ['undo', 'redo']]),
            ]),
            Section::make('Settings')->columnSpan(['lg' => 1])->schema([
                TextInput::make('slug')->label('Web address')->prefix('/page/')->required()->alphaDash()->unique(ignoreRecord: true)
                    ->helperText('Changing this breaks old links.'),
                Toggle::make('is_published')->label('Published')->default(true),
                TextInput::make('meta_title')->label('Google title')->maxLength(70),
                TextInput::make('meta_description')->label('Google description')->maxLength(160),
            ]),
        ]);
    }
}

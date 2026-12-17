<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('note')
                ->label('Private note')
                ->icon('heroicon-o-pencil')
                ->color('gray')
                ->fillForm(fn ($record) => ['admin_note' => $record->admin_note])
                ->schema([Textarea::make('admin_note')->label('Only admins see this')->rows(4)])
                ->action(fn ($record, array $data) => $record->forceFill($data)->save()),
            Action::make('whatsapp')
                ->label('WhatsApp buyer')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->url(fn ($record) => 'https://wa.me/'.preg_replace('/^0/', '60', preg_replace('/\D/', '', $record->phone)), shouldOpenInNewTab: true),
        ];
    }
}

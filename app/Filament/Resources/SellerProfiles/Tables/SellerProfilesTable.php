<?php

namespace App\Filament\Resources\SellerProfiles\Tables;

use App\Enums\SellerStatus;
use App\Models\SellerProfile;
use App\Notifications\SellerApplicationReviewed;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SellerProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('user')->withCount(['listings', 'soldListings']))
            ->columns([
                TextColumn::make('shop_name')->searchable()->weight('bold')->description(fn ($record) => $record->user?->name),
                TextColumn::make('status')->badge(),
                TextColumn::make('listings_count')->label('Items'),
                TextColumn::make('sold_listings_count')->label('Sold'),
                TextColumn::make('created_at')->label('Applied')->since()->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(SellerStatus::class)])
            ->recordActions([
                Action::make('approve')->icon('heroicon-o-check')->color('success')
                    ->visible(fn (SellerProfile $r) => $r->status !== SellerStatus::Approved)
                    ->requiresConfirmation()
                    ->action(fn (SellerProfile $r) => self::setStatus($r, SellerStatus::Approved)),
                Action::make('reject')->icon('heroicon-o-x-mark')->color('danger')
                    ->visible(fn (SellerProfile $r) => $r->status === SellerStatus::Pending)
                    ->schema([Textarea::make('note')->label('Reason (sent to applicant)')->required()])
                    ->action(fn (SellerProfile $r, array $data) => self::setStatus($r, SellerStatus::Rejected, $data['note'])),
                Action::make('suspend')->icon('heroicon-o-no-symbol')->color('danger')
                    ->visible(fn (SellerProfile $r) => $r->status === SellerStatus::Approved)
                    ->schema([Textarea::make('note')->label('Reason (private)')->required()])
                    ->requiresConfirmation()
                    ->modalDescription('Their items are hidden from the shop until you approve them again.')
                    ->action(fn (SellerProfile $r, array $data) => self::setStatus($r, SellerStatus::Suspended, $data['note'])),
                ViewAction::make(),
                EditAction::make(),
            ]);
    }

    public static function setStatus(SellerProfile $profile, SellerStatus $status, ?string $note = null): void
    {
        $profile->forceFill([
            'status' => $status,
            'admin_note' => $note ?? $profile->admin_note,
            'approved_at' => $status === SellerStatus::Approved ? now() : $profile->approved_at,
            'approved_by' => $status === SellerStatus::Approved ? auth()->id() : $profile->approved_by,
        ])->save();

        if (in_array($status, [SellerStatus::Approved, SellerStatus::Rejected], true)) {
            $profile->user->notify(new SellerApplicationReviewed($profile, $note));
        }
    }
}

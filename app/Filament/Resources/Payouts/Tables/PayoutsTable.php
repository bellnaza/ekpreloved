<?php

namespace App\Filament\Resources\Payouts\Tables;

use App\Actions\Sellers\ResolvePayout;
use App\Enums\PayoutStatus;
use App\Models\Payout;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PayoutsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('seller.sellerProfile'))
            ->columns([
                TextColumn::make('seller.sellerProfile.shop_name')->label('Seller')->weight('bold')->description(fn (Payout $r) => $r->seller?->name),
                TextColumn::make('amount')->formatStateUsing(fn ($state) => Money::format($state))->weight('bold'),
                TextColumn::make('bank')->label('Pay to')->state(fn (Payout $r) => collect([$r->bank_details['bank_name'] ?? null, $r->bank_details['account_name'] ?? null])->filter()->implode(' · '))
                    ->description(fn (Payout $r) => $r->bank_details['account_no'] ?? null)->copyable()->copyableState(fn (Payout $r) => $r->bank_details['account_no'] ?? ''),
                TextColumn::make('status')->badge(),
                TextColumn::make('reference_no')->label('Bank ref')->placeholder('—'),
                TextColumn::make('created_at')->label('Requested')->since()->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(PayoutStatus::class)->default(PayoutStatus::Requested->value)])
            ->recordActions([
                Action::make('paid')->label('Mark paid')->icon('heroicon-o-check')->color('success')
                    ->visible(fn (Payout $r) => $r->status === PayoutStatus::Requested)
                    ->modalDescription(fn (Payout $r) => 'Transfer '.Money::format($r->amount).' from your bank first, then record it here. The seller gets an email.')
                    ->schema([
                        TextInput::make('reference_no')->label('Bank transfer reference')->required(),
                        FileUpload::make('proof_path')->label('Receipt screenshot (optional)')->image()->disk('local')->directory('payout-proofs'),
                    ])
                    ->action(fn (Payout $r, array $data) => app(ResolvePayout::class)->paid($r, $data['reference_no'], $data['proof_path'] ?? null)),
                Action::make('reject')->icon('heroicon-o-x-mark')->color('danger')
                    ->visible(fn (Payout $r) => $r->status === PayoutStatus::Requested)
                    ->schema([Textarea::make('note')->label('Reason (sent to seller)')->required()])
                    ->modalDescription('The amount goes back to the seller’s available balance.')
                    ->action(fn (Payout $r, array $data) => app(ResolvePayout::class)->reject($r, $data['note'])),
            ]);
    }
}

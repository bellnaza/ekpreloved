<?php

namespace App\Filament\Pages;

use App\Filament\Support\MoneyInput;
use App\Models\Setting;
use App\Support\Malaysia;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Shop rules Eleana can change without a developer (stored in the settings table). */
class Settings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 9;

    protected string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(collect(Setting::DEFAULTS)->keys()->mapWithKeys(fn ($k) => [$k => Setting::get($k)])->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->tabs([
                Tab::make('Shop')->icon('heroicon-o-building-storefront')->columns(2)->schema([
                    TextInput::make('announcement')->label('Announcement bar')->maxLength(90)->columnSpanFull()
                        ->helperText('The thin strip at the very top of every page. Leave empty to hide it.'),
                    Toggle::make('guest_checkout')->label('Allow checkout without an account'),
                    TextInput::make('reservation_minutes')->label('Hold items during payment for')->numeric()->minValue(5)->maxValue(60)->suffix('minutes'),
                ]),
                Tab::make('Shipping')->icon('heroicon-o-truck')->columns(3)->schema([
                    MoneyInput::make('shipping_west_first_kg')->label('West Malaysia, first kg')->required(),
                    MoneyInput::make('shipping_east_first_kg')->label('Sabah / Sarawak / Labuan, first kg')->required(),
                    MoneyInput::make('shipping_extra_kg')->label('Each extra kg')->required(),
                    MoneyInput::make('free_shipping_threshold')->label('Free shipping from (EK stock, West)')
                        ->helperText('Set 0 to turn free shipping off.'),
                    Select::make('pickup_state')->label('You post parcels from')->options(array_combine(Malaysia::STATES, Malaysia::STATES)),
                ]),
                Tab::make('Sellers')->icon('heroicon-o-user-group')->columns(3)->schema([
                    Toggle::make('marketplace_enabled')->label('Customers can open their own seller shop')->columnSpanFull()
                        ->helperText('Off: the Sell page invites people to send their items to EK Preloved; you check them and buy the ones you want. Seller accounts and applications are paused.'),
                    TextInput::make('commission_rate')->label('Commission on each sale')->numeric()->minValue(0)->maxValue(50)->suffix('%')->required()
                        ->helperText('Applies to new orders. You can set a different rate per seller.'),
                    MoneyInput::make('payout_minimum')->label('Minimum payout')->required(),
                    TextInput::make('auto_complete_days')->label('Buyer has … days to report a problem')->numeric()->minValue(1)->maxValue(14)->suffix('days'),
                ]),
                Tab::make('Contact & social')->icon('heroicon-o-chat-bubble-left-right')->columns(2)->schema([
                    TextInput::make('contact_email')->email()->required(),
                    TextInput::make('contact_whatsapp')->label('WhatsApp number')->tel()->placeholder('012-345 6789'),
                    TextInput::make('instagram_url')->label('Instagram link')->url()->placeholder('https://instagram.com/ekpreloved'),
                    TextInput::make('facebook_url')->label('Facebook link')->url(),
                    TextInput::make('tiktok_url')->label('TikTok link')->url()->placeholder('https://www.tiktok.com/@ekpreloved'),
                    TextInput::make('threads_url')->label('Threads link')->url()->placeholder('https://www.threads.com/@ekpreloved'),
                ]),
            ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            if (array_key_exists($key, Setting::DEFAULTS)) {
                Setting::put($key, is_numeric($value) && ! is_bool(Setting::DEFAULTS[$key]) && is_int(Setting::DEFAULTS[$key]) ? (int) $value : $value);
            }
        }

        Notification::make()->title('Settings saved')->success()->send();
    }
}

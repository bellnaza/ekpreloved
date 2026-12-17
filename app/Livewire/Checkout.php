<?php

namespace App\Livewire;

use App\Actions\Orders\PlaceOrder;
use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\ShippingCalculator;
use App\Support\Malaysia;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Checkout')]
class Checkout extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $line1 = '';

    public string $line2 = '';

    public string $city = '';

    public string $postcode = '';

    public string $state = '';

    public string $note = '';

    public bool $saveAddress = true;

    public function mount(CartService $cart): mixed
    {
        if ($this->available()->isEmpty()) {
            return $this->redirectRoute('cart');
        }

        $user = auth()->user();
        if (! $user && ! Setting::get('guest_checkout')) {
            session()->put('url.intended', route('checkout'));

            return $this->redirectRoute('login');
        }

        if ($user) {
            $this->fill(['name' => $user->name, 'email' => $user->email, 'phone' => (string) $user->phone]);
            if ($address = $user->addresses()->orderByDesc('is_default')->latest()->first()) {
                $this->fill([
                    'name' => $address->recipient_name, 'phone' => $address->phone, 'line1' => $address->line1,
                    'line2' => (string) $address->line2, 'city' => $address->city, 'postcode' => $address->postcode, 'state' => $address->state,
                ]);
                $this->saveAddress = false;
            }
        }

        return null;
    }

    private function available(): Collection
    {
        return app(CartService::class)->items()
            ->filter(fn ($i) => $i->product?->status === ProductStatus::Active)
            ->map->product;
    }

    /** One parcel per seller, each with its own shipping quote. */
    #[Computed]
    public function parcels(): Collection
    {
        $shipping = app(ShippingCalculator::class);

        return $this->available()->groupBy(fn ($p) => $p->seller_id ?? 0)->map(function ($items, $sellerId) use ($shipping) {
            $subtotal = $items->sum('price');

            return [
                'from' => $sellerId ? ($items->first()->seller?->sellerProfile?->shop_name ?? 'Seller') : 'EK Preloved',
                'items' => $items,
                'subtotal' => $subtotal,
                'shipping' => $this->state ? $shipping->quote($items->sum('weight_grams'), $this->state, $subtotal, ! $sellerId) : null,
            ];
        })->values();
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{9,20}$/'],
            'line1' => ['required', 'string', 'max:150'],
            'line2' => ['nullable', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'postcode' => ['required', 'digits:5'],
            'state' => ['required', Rule::in(Malaysia::STATES)],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function messages(): array
    {
        return ['phone.regex' => 'Please enter a valid phone number, e.g. 012-345 6789.', 'postcode.digits' => 'Malaysian postcodes have 5 digits.'];
    }

    public function placeOrder(PlaceOrder $placeOrder, CartService $cart): mixed
    {
        $data = $this->validate();
        $address = [
            'recipient_name' => $data['name'], 'phone' => $data['phone'], 'line1' => $data['line1'], 'line2' => $data['line2'] ?: null,
            'city' => $data['city'], 'postcode' => $data['postcode'], 'state' => $data['state'], 'country' => 'Malaysia',
        ];

        try {
            $order = $placeOrder->handle(
                $this->available()->modelKeys(),
                ['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'address' => $address, 'note' => $data['note'] ?: null],
                PaymentMethod::SecurePayFpx,
                auth()->user(),
            );
        } catch (ValidationException $e) {
            unset($this->parcels);
            $this->addError('cart', $e->validator->errors()->first('cart'));

            return null;
        }

        $user = auth()->user();
        if ($user && $this->saveAddress) {
            $user->addresses()->create($address + ['is_default' => ! $user->addresses()->exists()]);
        }

        // Reserved items leave the cart; if payment is cancelled they go back on sale.
        foreach ($order->items()->get() as $item) {
            $cart->remove($item->product_id);
        }

        return $this->redirect(URL::signedRoute('payment.pay', $order));
    }

    public function render()
    {
        return view('livewire.checkout', ['states' => Malaysia::STATES]);
    }
}

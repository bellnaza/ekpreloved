<x-layouts.account title="Addresses">
    <div class="grid gap-3 sm:grid-cols-2">
        @forelse ($addresses as $address)
            <div class="rounded-card bg-white p-5 text-sm shadow-soft">
                <p class="font-bold">{{ $address->recipient_name }} @if ($address->is_default)<span class="ml-1 rounded-full bg-sage-light px-2 py-0.5 text-[11px]">Default</span>@endif</p>
                <p class="mt-1 text-ink-muted">{{ $address->line1 }}@if ($address->line2), {{ $address->line2 }}@endif<br>{{ $address->postcode }} {{ $address->city }}, {{ $address->state }}<br>{{ $address->phone }}</p>
                <form method="post" action="{{ route('account.addresses.destroy', $address) }}" class="mt-3">
                    @csrf @method('delete')
                    <button class="text-xs font-medium text-ink-muted underline hover:text-danger">Remove</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-ink-muted sm:col-span-2">No saved addresses yet. Addresses you use at checkout are saved here.</p>
        @endforelse
    </div>

    <details class="mt-6 rounded-card bg-white p-5 shadow-soft" @if ($errors->any()) open @endif>
        <summary class="cursor-pointer font-bold">Add a new address</summary>
        <form method="post" action="{{ route('account.addresses.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
            @csrf
            <x-ui.input label="Recipient name" name="recipient_name" autocomplete="name" required />
            <x-ui.input label="Phone" name="phone" type="tel" autocomplete="tel" required />
            <x-ui.input label="Address" name="line1" autocomplete="address-line1" class="sm:col-span-2" required />
            <x-ui.input label="Address line 2 (optional)" name="line2" autocomplete="address-line2" class="sm:col-span-2" />
            <x-ui.input label="Postcode" name="postcode" inputmode="numeric" maxlength="5" required />
            <x-ui.input label="City" name="city" required />
            <div class="sm:col-span-2">
                <label for="state" class="mb-1.5 block text-sm font-medium">State</label>
                <select id="state" name="state" required class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                    <option value="">Choose…</option>
                    @foreach ($states as $s)<option @selected(old('state') === $s)>{{ $s }}</option>@endforeach
                </select>
            </div>
            <x-ui.button type="submit" variant="solid" class="sm:col-span-2 sm:justify-self-start">Save address</x-ui.button>
        </form>
    </details>
</x-layouts.account>

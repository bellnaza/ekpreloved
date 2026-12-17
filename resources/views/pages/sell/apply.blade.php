<x-layouts.app title="Apply to sell">
    <section class="container-page max-w-2xl pt-8 md:pt-12">
        <h1 class="text-3xl md:text-4xl">Apply to sell</h1>
        <p class="mt-2 text-ink-muted">One short form. We review applications within 1–2 working days.</p>

        <form method="post" action="{{ route('sell.store') }}" class="mt-6 space-y-5">
            @csrf
            <div class="space-y-4 rounded-card bg-white p-5 shadow-soft sm:p-6">
                <h2 class="font-sans text-base font-bold">Your shop</h2>
                <x-ui.input label="Shop name" name="shop_name" required maxlength="40" placeholder="E.g. Kak Ros Closet" hint="Buyers see this on your items." />
                <x-ui.input type="textarea" label="About you (optional)" name="bio" rows="2" placeholder="E.g. Mum of three, selling outgrown kids' clothes in great condition." />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input label="Phone (for couriers & us)" name="phone" type="tel" :value="auth()->user()->phone" required />
                    <div>
                        <label for="pickup_state" class="mb-1.5 block text-sm font-medium">You'll post parcels from</label>
                        <select id="pickup_state" name="pickup_state" required class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                            <option value="">Choose state…</option>
                            @foreach ($states as $s)<option @selected(old('pickup_state') === $s)>{{ $s }}</option>@endforeach
                        </select>
                        @error('pickup_state')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="space-y-4 rounded-card bg-white p-5 shadow-soft sm:p-6">
                <h2 class="font-sans text-base font-bold">Where we send your money</h2>
                <div>
                    <label for="bank_name" class="mb-1.5 block text-sm font-medium">Bank</label>
                    <select id="bank_name" name="bank_name" required class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                        <option value="">Choose bank…</option>
                        @foreach ($banks as $b)<option @selected(old('bank_name') === $b)>{{ $b }}</option>@endforeach
                    </select>
                    @error('bank_name')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <x-ui.input label="Account holder name" name="bank_account_name" required hint="Exactly as on your bank account." />
                <x-ui.input label="Account number" name="bank_account_no" inputmode="numeric" required autocomplete="off" hint="Stored encrypted. Only used to pay you." />
            </div>

            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="agree" value="1" class="mt-0.5 size-4 accent-brand" @checked(old('agree'))>
                <span>I own the items I'll sell, will describe them honestly, post within 3 working days, and agree to the <a href="{{ route('page.show', 'terms') }}" class="font-medium text-brand underline" target="_blank">seller terms</a>.</span>
            </label>
            @error('agree')<p class="-mt-3 text-sm text-danger">{{ $message }}</p>@enderror

            <x-ui.button type="submit" variant="solid" icon="arrow-right" class="w-full sm:w-auto">Send application</x-ui.button>
        </form>
    </section>
</x-layouts.app>

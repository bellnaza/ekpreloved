@php
    $field = 'h-12 w-full rounded-2xl border bg-white px-4 text-base focus:outline-none focus:ring-2 focus:ring-brand-50 border-chalk focus:border-blush';
    $err = fn ($k) => $errors->has($k) ? ' !border-danger' : '';
@endphp
<div class="container-page max-w-3xl pt-6 md:pt-10">
    <a href="{{ route('seller.listings') }}" class="inline-flex items-center gap-1 text-sm text-ink-muted hover:text-brand"><x-ui.icon name="chevron-left" size="16" /> My listings</a>
    <h1 class="mt-2 text-3xl md:text-4xl">{{ $product ? 'Edit listing' : 'List an item' }}</h1>
    @if ($product)
        <p class="mt-1 text-sm text-ink-muted">Changes are checked by EK before the item shows in the shop again.</p>
    @endif

    <form wire:submit="save" class="mt-6 space-y-5">
        {{-- Photos --}}
        <section class="rounded-card bg-white p-5 shadow-soft sm:p-6">
            <h2 class="font-sans text-base font-bold">Photos</h2>
            <p class="mt-1 text-sm text-ink-muted">Up to 8. Daylight, plain background, front, back, label, and any flaws close up. The first is the cover.</p>
            <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4">
                @foreach ($existingImages as $image)
                    <div class="relative" wire:key="img-{{ $image->id }}">
                        <img src="{{ $image->url() }}" alt="" class="aspect-[4/5] w-full rounded-xl object-cover">
                        <button type="button" wire:click="removeExisting({{ $image->id }})" class="absolute right-1.5 top-1.5 grid size-7 place-items-center rounded-full bg-white/90 shadow" aria-label="Remove photo"><x-ui.icon name="x" size="14" /></button>
                    </div>
                @endforeach
                @foreach ($photos as $i => $photo)
                    <div class="relative" wire:key="new-{{ $i }}">
                        @if (method_exists($photo, 'isPreviewable') && $photo->isPreviewable())
                            <img src="{{ $photo->temporaryUrl() }}" alt="" class="aspect-[4/5] w-full rounded-xl object-cover">
                        @else
                            <div class="grid aspect-[4/5] w-full place-items-center rounded-xl bg-chalk-light text-xs">Photo</div>
                        @endif
                        <button type="button" wire:click="removeNew({{ $i }})" class="absolute right-1.5 top-1.5 grid size-7 place-items-center rounded-full bg-white/90 shadow" aria-label="Remove photo"><x-ui.icon name="x" size="14" /></button>
                    </div>
                @endforeach
                @if ($existingImages->count() + count($photos) < 8)
                    <label class="grid aspect-[4/5] cursor-pointer place-items-center rounded-xl border-2 border-dashed border-blush bg-brand-50/40 text-center text-sm font-medium text-brand hover:bg-brand-50">
                        <span wire:loading.remove wire:target="photos"><x-ui.icon name="plus" class="mx-auto" /> Add photos</span>
                        <span wire:loading wire:target="photos">Uploading…</span>
                        <input type="file" wire:model="photos" accept="image/*" multiple class="sr-only">
                    </label>
                @endif
            </div>
            @error('photos')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            @error('photos.*')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
        </section>

        {{-- Details --}}
        <section class="grid gap-4 rounded-card bg-white p-5 shadow-soft sm:grid-cols-2 sm:p-6">
            <h2 class="font-sans text-base font-bold sm:col-span-2">About the item</h2>
            <div class="sm:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-medium">Title</label>
                <input id="title" wire:model.blur="title" maxlength="120" placeholder="E.g. Zara floral midi wrap dress" class="{{ $field.$err('title') }}">
                @error('title')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium">Category</label>
                <select id="category_id" wire:model="category_id" class="{{ $field.$err('category_id') }}">
                    <option value="">Choose…</option>
                    @foreach ($categories as $parent)
                        <optgroup label="{{ $parent->name }}">
                            @foreach ($parent->children as $child)<option value="{{ $child->id }}">{{ $child->name }}</option>@endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1.5 text-sm text-danger">Please choose a category.</p>@enderror
            </div>
            <div>
                <label for="brand" class="mb-1.5 block text-sm font-medium">Brand <span class="font-normal text-ink-muted">(optional)</span></label>
                <input id="brand" wire:model.blur="brand" placeholder="Zara, Uniqlo, Padini…" class="{{ $field }}">
            </div>
            <div>
                <label for="size" class="mb-1.5 block text-sm font-medium">Size</label>
                <input id="size" wire:model.blur="size" placeholder="S, M, UK 10, 3-4Y…" class="{{ $field }}">
            </div>
            <div>
                <label for="colour" class="mb-1.5 block text-sm font-medium">Colour</label>
                <input id="colour" wire:model.blur="colour" class="{{ $field }}">
            </div>
            <fieldset class="sm:col-span-2">
                <legend class="mb-2 text-sm font-medium">Condition</legend>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($conditions as $c)
                        <label class="flex cursor-pointer gap-3 rounded-2xl border p-3 has-[:checked]:border-brand has-[:checked]:bg-brand-50 {{ $errors->has('condition') ? 'border-danger' : 'border-chalk' }}">
                            <input type="radio" wire:model="condition" value="{{ $c->value }}" class="mt-1 accent-brand">
                            <span><span class="block text-sm font-bold">{{ $c->label() }}</span><span class="text-xs text-ink-muted">{{ $c->description() }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('condition')<p class="mt-1.5 text-sm text-danger">Please choose the condition.</p>@enderror
            </fieldset>
            <div class="sm:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-medium">Description</label>
                <textarea id="description" wire:model.blur="description" rows="4" placeholder="Fabric, fit, how often it was worn, measurements…" class="w-full rounded-2xl border bg-white px-4 py-3 text-base focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50 {{ $errors->has('description') ? 'border-danger' : 'border-chalk' }}"></textarea>
                @error('description')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="flaws" class="mb-1.5 block text-sm font-medium">Any flaws? <span class="font-normal text-ink-muted">(honesty sells, and avoids returns)</span></label>
                <textarea id="flaws" wire:model.blur="flaws" rows="2" placeholder="E.g. small mark on left sleeve (photo 4)" class="w-full rounded-2xl border border-chalk bg-white px-4 py-3 text-base focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50"></textarea>
            </div>
        </section>

        {{-- Price & shipping --}}
        <section class="grid gap-4 rounded-card bg-white p-5 shadow-soft sm:grid-cols-2 sm:p-6">
            <h2 class="font-sans text-base font-bold sm:col-span-2">Price & parcel</h2>
            <div>
                <label for="price" class="mb-1.5 block text-sm font-medium">Your price</label>
                <div class="relative"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted">RM</span>
                    <input id="price" wire:model.blur="price" inputmode="decimal" placeholder="45.00" class="{{ $field.$err('price') }} pl-12"></div>
                @error('price')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                @if (is_numeric($price) && $price > 0)
                    @php $rate = (float) (auth()->user()->sellerProfile->commission_rate ?? \App\Models\Setting::get('commission_rate')); @endphp
                    <p class="mt-1.5 text-xs text-ink-muted">You'll receive {{ \App\Support\Money::format((int) round($price * 100 * (1 - $rate / 100))) }} + shipping</p>
                @endif
            </div>
            <div>
                <label for="original_price" class="mb-1.5 block text-sm font-medium">Original price <span class="font-normal text-ink-muted">(optional)</span></label>
                <div class="relative"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted">RM</span>
                    <input id="original_price" wire:model.blur="original_price" inputmode="decimal" class="{{ $field.$err('original_price') }} pl-12"></div>
                @error('original_price')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="weight" class="mb-1.5 block text-sm font-medium">Parcel size (for shipping cost)</label>
                <select id="weight" wire:model="weight_grams" class="{{ $field }}">
                    @foreach (\App\Livewire\Seller\ListingForm::WEIGHTS as $g => $label)<option value="{{ $g }}">{{ $label }}</option>@endforeach
                </select>
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 pb-4 sm:flex-row sm:items-center">
            <x-ui.button type="submit" variant="solid" icon="arrow-right" class="w-full sm:w-auto" wire:loading.attr="disabled" wire:target="save,photos">
                <span wire:loading.remove wire:target="save">Send for review</span><span wire:loading wire:target="save">Saving photos…</span>
            </x-ui.button>
            @if ($errors->any())<p class="text-sm text-danger" role="alert">Please check the highlighted fields.</p>@endif
        </div>
    </form>
</div>

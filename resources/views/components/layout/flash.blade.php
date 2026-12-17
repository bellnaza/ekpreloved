@php $message = session('success') ?? session('error'); $isError = session()->has('error'); @endphp
@if ($message)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition.opacity.duration.300ms
         class="fixed inset-x-4 top-24 z-[55] mx-auto flex max-w-sm items-center gap-3 rounded-2xl px-4 py-3 text-sm shadow-lift md:top-28 {{ $isError ? 'bg-danger text-white' : 'bg-ink text-white' }}"
         role="{{ $isError ? 'alert' : 'status' }}">
        <x-ui.icon :name="$isError ? 'x' : 'badge-check'" size="18" />
        <p class="flex-1">{{ $message }}</p>
        @if (session('cart_added'))
            <a href="{{ route('cart') }}" class="font-bold underline">View cart</a>
        @endif
    </div>
@endif

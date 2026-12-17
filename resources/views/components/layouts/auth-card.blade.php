@props(['title', 'subtitle' => null])
<x-layouts.app :title="$title">
    <section class="container-page grid place-items-center py-10 md:py-16">
        <div class="w-full max-w-md">
            <div class="rounded-[1.75rem] bg-white p-6 shadow-soft sm:p-9">
                <h1 class="text-3xl text-ink">{{ $title }}</h1>
                @if ($subtitle)<p class="mt-2 text-sm text-ink-muted">{{ $subtitle }}</p>@endif
                @if (session('status'))
                    <p class="mt-5 rounded-2xl bg-sage-light px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
                @endif
                <div class="mt-6">{{ $slot }}</div>
            </div>
            @isset($footer)<div class="mt-5 text-center text-sm text-ink-muted">{{ $footer }}</div>@endisset
        </div>
    </section>
</x-layouts.app>

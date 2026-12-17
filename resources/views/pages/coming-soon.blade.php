<x-layouts.app :title="$title">
    <section class="container-page grid min-h-[55vh] place-items-center py-16 text-center">
        <div class="max-w-md">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-sage-light text-ink"><x-ui.icon name="leaf" size="28" /></span>
            <h1 class="mt-5 text-3xl text-ink">{{ $title }} is coming soon</h1>
            <p class="mt-3 text-ink-muted">We're still putting this page together. In the meantime, have a look at what's new.</p>
            <x-ui.button :href="route('home')" class="mt-6">Back to home</x-ui.button>
        </div>
    </section>
</x-layouts.app>

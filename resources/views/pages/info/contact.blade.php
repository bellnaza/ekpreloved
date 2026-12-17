<x-layouts.app title="Contact us">
    <div class="container-page max-w-4xl pt-8 md:pt-14">
        <h1 class="text-4xl text-ink md:text-5xl">Say hello</h1>
        <p class="mt-2 text-ink-muted">Questions about an item, an order or selling with us? We're happy to help.</p>

        <div class="mt-8 grid gap-6 md:grid-cols-[1fr_280px]">
            <form method="post" action="{{ route('contact.send') }}" class="space-y-4 rounded-card bg-white p-5 shadow-soft sm:p-7">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input label="Your name" name="name" autocomplete="name" :value="auth()->user()?->name" required />
                    <x-ui.input label="Email" name="email" type="email" autocomplete="email" :value="auth()->user()?->email" required />
                </div>
                <x-ui.input label="Subject (optional)" name="subject" placeholder="E.g. order EK2612-0001" />
                <x-ui.input type="textarea" label="Message" name="message" rows="5" required />
                <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <x-ui.button type="submit" variant="solid" icon="arrow-right">Send message</x-ui.button>
            </form>

            <aside class="space-y-3 text-sm">
                @if ($whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-card bg-sage-light p-4 font-medium hover:shadow-soft">
                        <x-ui.icon name="badge-check" /> WhatsApp us<br><span class="font-normal text-ink-muted">{{ $whatsapp }}</span>
                    </a>
                @endif
                <a href="mailto:{{ $email }}" class="flex items-center gap-3 rounded-card bg-white p-4 font-medium shadow-soft hover:text-brand">
                    <x-ui.icon name="arrow-right" /> <span>Email<br><span class="font-normal text-ink-muted">{{ $email }}</span></span>
                </a>
                @if ($instagram)
                    <a href="{{ $instagram }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-card bg-white p-4 font-medium shadow-soft hover:text-brand"><x-ui.icon name="instagram" /> Instagram</a>
                @endif
                <p class="px-1 text-ink-muted">We reply Monday–Friday, 9am–6pm.</p>
            </aside>
        </div>
    </div>
</x-layouts.app>

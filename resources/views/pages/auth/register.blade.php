<x-layouts.auth-card title="Create your account" subtitle="Takes a minute. Then shop, save favourites, or start selling.">
    <form method="post" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-ui.input label="Full name" name="name" autocomplete="name" required autofocus />
        <x-ui.input label="Email" name="email" type="email" autocomplete="email" required />
        <x-ui.input label="Phone (optional)" name="phone" type="tel" autocomplete="tel" placeholder="012-345 6789" hint="Couriers use it to reach you." />
        <x-ui.input label="Password" name="password" type="password" autocomplete="new-password" required hint="At least 8 characters." />
        <x-ui.input label="Confirm password" name="password_confirmation" type="password" autocomplete="new-password" required />
        <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <p class="text-xs text-ink-muted">By creating an account you agree to our <a href="{{ route('page.show', 'terms') }}" class="underline">Terms</a> and <a href="{{ route('page.show', 'privacy') }}" class="underline">Privacy Policy</a>.</p>
        <x-ui.button type="submit" variant="solid" class="w-full">Create account</x-ui.button>
    </form>
    <x-slot:footer>Already have an account? <a href="{{ route('login') }}" class="font-medium text-brand hover:underline">Log in</a></x-slot:footer>
</x-layouts.auth-card>

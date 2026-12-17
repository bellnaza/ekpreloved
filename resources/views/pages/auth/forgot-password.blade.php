<x-layouts.auth-card title="Forgot password?" subtitle="Enter your email and we'll send you a link to choose a new one.">
    <form method="post" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-ui.input label="Email" name="email" type="email" autocomplete="email" required autofocus />
        <x-ui.button type="submit" variant="solid" class="w-full">Send reset link</x-ui.button>
    </form>
    <x-slot:footer><a href="{{ route('login') }}" class="font-medium text-brand hover:underline">Back to log in</a></x-slot:footer>
</x-layouts.auth-card>

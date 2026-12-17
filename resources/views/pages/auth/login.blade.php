<x-layouts.auth-card title="Welcome back" subtitle="Log in to track orders, save favourites and sell with EK.">
    <form method="post" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-ui.input label="Email" name="email" type="email" autocomplete="email" required autofocus />
        <x-ui.input label="Password" name="password" type="password" autocomplete="current-password" required />
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="size-4 rounded accent-brand"> Remember me</label>
            <a href="{{ route('password.request') }}" class="font-medium text-brand hover:underline">Forgot password?</a>
        </div>
        <x-ui.button type="submit" variant="solid" class="w-full">Log in</x-ui.button>
    </form>
    <x-slot:footer>New to EK Preloved? <a href="{{ route('register') }}" class="font-medium text-brand hover:underline">Create an account</a></x-slot:footer>
</x-layouts.auth-card>

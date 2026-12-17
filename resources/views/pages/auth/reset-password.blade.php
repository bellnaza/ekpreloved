<x-layouts.auth-card title="Choose a new password">
    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-ui.input label="Email" name="email" type="email" :value="$request->email" autocomplete="email" required />
        <x-ui.input label="New password" name="password" type="password" autocomplete="new-password" required />
        <x-ui.input label="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" required />
        <x-ui.button type="submit" variant="solid" class="w-full">Save new password</x-ui.button>
    </form>
</x-layouts.auth-card>

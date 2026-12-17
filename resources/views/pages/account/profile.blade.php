<x-layouts.account title="Profile & password">
    <div class="space-y-5">
        <section class="rounded-card bg-white p-5 shadow-soft sm:p-6">
            <h2 class="font-sans text-base font-bold">Your details</h2>
            @if (session('status') === 'profile-information-updated')<p class="mt-2 text-sm text-ink-muted" role="status">Saved.</p>@endif
            <form method="post" action="{{ route('user-profile-information.update') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf @method('put')
                @php $bag = $errors->getBag('updateProfileInformation'); @endphp
                @foreach ([['name', 'Full name', 'text', $user->name], ['email', 'Email', 'email', $user->email], ['phone', 'Phone', 'tel', $user->phone]] as [$key, $label, $type, $value])
                    <div>
                        <label for="p-{{ $key }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
                        <input id="p-{{ $key }}" name="{{ $key }}" type="{{ $type }}" value="{{ old($key, $value) }}" class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                        @if ($bag->has($key))<p class="mt-1.5 text-sm text-danger">{{ $bag->first($key) }}</p>@endif
                    </div>
                @endforeach
                <x-ui.button type="submit" variant="solid" class="sm:col-span-2 sm:justify-self-start">Save details</x-ui.button>
            </form>
        </section>

        <section class="rounded-card bg-white p-5 shadow-soft sm:p-6">
            <h2 class="font-sans text-base font-bold">Change password</h2>
            @if (session('status') === 'password-updated')<p class="mt-2 text-sm text-ink-muted" role="status">Password changed.</p>@endif
            <form method="post" action="{{ route('user-password.update') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf @method('put')
                @php $bag = $errors->getBag('updatePassword'); @endphp
                @foreach ([['current_password', 'Current password', 'current-password'], ['password', 'New password', 'new-password'], ['password_confirmation', 'Confirm new password', 'new-password']] as [$key, $label, $auto])
                    <div @class(['sm:col-span-2' => $key === 'current_password'])>
                        <label for="pw-{{ $key }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
                        <input id="pw-{{ $key }}" name="{{ $key }}" type="password" autocomplete="{{ $auto }}" class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                        @if ($bag->has($key))<p class="mt-1.5 text-sm text-danger">{{ $bag->first($key) }}</p>@endif
                    </div>
                @endforeach
                <x-ui.button type="submit" variant="solid" class="sm:col-span-2 sm:justify-self-start">Change password</x-ui.button>
            </form>
        </section>
    </div>
</x-layouts.account>

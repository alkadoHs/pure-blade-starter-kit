<x-layouts.auth>
    <section class="w-full max-w-lg mx-4 p-6 md:p-10 bg-white dark:bg-zinc-900 dark:border-zinc-700 rounded-sm shadow-md">
        <form action="{{ route('password.update') }}" method="POST" class="block w-full">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="flex items-center gap-2">
                <img src="/logo.png" alt="Logo" class="h-13 mb-6 block">
                <h2 class="text-3xl font-normal mb-2 text-zinc-900 dark:text-zinc-100">Set a new password</h2>
            </div>

            <div class="space-y-6">
                <div class="space-y-1">
                    <label for="email" class="block font-medium text-zinc-700 dark:text-zinc-300">Email address</label>
                    <x-input id="email" type="email" name="email" required value="{{ $email ?? old('email') }}" disabled />
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="password" class="block font-medium text-zinc-700 dark:text-zinc-300">New password</label>
                    <x-input id="password" type="password" name="password" required autocomplete="new-password" />
                    @error('password')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="password_confirmation" class="block font-medium text-zinc-700 dark:text-zinc-300">Confirm password</label>
                    <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>
            </div>

            <div class="mt-6">
                <x-button type="submit">Reset password</x-button>
            </div>
        </form>
    </section>

    <div class="mt-4 max-w-sm w-full px-6 md:px-10 flex flex-col gap-3 justify-center text-center">
        <x-link-button variant="outline" href="{{ route('login') }}">Back to login</x-link-button>
    </div>
</x-layouts.auth>

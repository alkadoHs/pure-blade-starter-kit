<x-layouts.auth>
    <section class="w-full max-w-lg mx-4 p-6 md:p-10 bg-white dark:bg-zinc-900 dark:border-zinc-700 rounded-sm shadow-md">
    <form action="{{ route('password.email') }}" method="POST" class="block w-full">
            @csrf
            <div class="flex items-center gap-2">
                <img src="/logo.png" alt="Logo" class="h-13 mb-6 block">
                <h2 class="text-3xl font-normal mb-2 text-zinc-900 dark:text-zinc-100">Reset Password</h2>
            </div>
            <div class="space-y-6">
                <div class="space-y-1">
                    <label for="email" class="block font-medium text-zinc-700 dark:text-zinc-300">Email address</label>
                    <x-input id="email" type="email" name="email" required autofocus autocomplete="off" value="{{ old('email') }}" />
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-6">
                <x-button type="submit">{{ __('Reset password') }}</x-button>
            </div>
        </form>
    </section>

    <div class="mt-4 max-w-sm w-full px-6 md:px-10 flex flex-col gap-3 justify-center text-center">
        <x-link-button variant="outline" href="{{ route('login') }}">Back to login</x-link-button>
    </div>
</x-layouts.auth>
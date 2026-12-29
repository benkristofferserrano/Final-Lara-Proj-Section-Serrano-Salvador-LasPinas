<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="auth-form-actions mt-6">
            <a class="auth-text-link" href="{{ route('login') }}">← Back to Log in</a>
            <x-primary-button class="auth-submit-button">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="auth-switch-panel auth-switch-panel--compact">
            <span>New to BITS?</span>
            <a class="auth-outline-link" href="{{ route('register') }}">Create an account <span aria-hidden="true">→</span></a>
        </div>
    @endif
</x-guest-layout>

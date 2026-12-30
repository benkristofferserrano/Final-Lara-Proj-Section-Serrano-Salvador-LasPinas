 <x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900">Create Your BITS Account</h1>
        <p class="mt-2 text-sm text-gray-600">
            Register using your official CarSU email address.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                placeholder="Enter your full name"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Student Number -->
        <div class="mt-4">
            <x-input-label for="student_number" :value="__('Student Number')" />
            <x-text-input
                id="student_number"
                class="block mt-1 w-full"
                type="text"
                name="student_number"
                :value="old('student_number')"
                placeholder="251-02152"
                required
                autocomplete="off"
            />
            <p class="mt-1 text-xs text-gray-500">Use the student number printed on your CSU ID (format: XXX-XXXXX).</p>
            <x-input-error :messages="$errors->get('student_number')" class="mt-2" />
        </div>

        <!-- CSU Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('CSU Email Address')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="name@carsu.edu.ph"
                required
                autocomplete="username"
            />
            <p class="mt-1 text-xs text-gray-500">
                Use your official @carsu.edu.ph email address.
            </p>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative mt-1">
                <x-text-input id="password" class="block w-full pr-16" type="password" name="password"
                    required autocomplete="new-password" placeholder="Create a password" />
                <button type="button" data-password-toggle="password" aria-controls="password" aria-pressed="false"
                    class="absolute inset-y-0 right-3 my-auto text-sm font-semibold text-indigo-600 hover:text-indigo-800">Show</button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="relative mt-1">
                <x-text-input id="password_confirmation" class="block w-full pr-16" type="password" name="password_confirmation"
                    required autocomplete="new-password" placeholder="Re-enter your password" />
                <button type="button" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-pressed="false"
                    class="absolute inset-y-0 right-3 my-auto text-sm font-semibold text-indigo-600 hover:text-indigo-800">Show</button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="auth-form-actions mt-6">
            <a class="auth-text-link" href="{{ route('login') }}">Already have an account? Log in</a>
            <x-primary-button class="auth-submit-button">{{ __('Create Account') }}</x-primary-button>
        </div>
    </form>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                const visible = input.type === 'password';
                input.type = visible ? 'text' : 'password';
                button.textContent = visible ? 'Hide' : 'Show';
                button.setAttribute('aria-pressed', String(visible));
            });
        });
    </script>
</x-guest-layout>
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
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Create a password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Re-enter your password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}"
            >
                Already registered?
            </a>

            <x-primary-button>
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
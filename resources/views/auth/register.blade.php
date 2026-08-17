{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<x-app-layout>
  <div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-lg border border-[#5e1f12]/10">
      
      <div class="text-center mb-6">
        <h2 class="text-2xl font-bold brand-text-brown">Create an Account 🍰</h2>
        <p class="text-xs text-gray-500 mt-1">Join Creamy Cakes to track your orders easily</p>
      </div>

      <!-- Validation Errors -->
      @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-xs text-red-600">
          <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="name" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Full Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <div>
          <label for="email" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Password</label>
          <input type="password" id="password" name="password" required
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Confirm Password</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <x-recaptcha />

        <button type="submit" class="w-full py-3 px-4 brand-bg-brown text-white font-semibold rounded-full shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200">
          Register Account
        </button>
      </form>

      <p class="text-center text-xs text-gray-500 mt-6">
        Already have an account? 
        <a href="{{ route('login') }}" class="brand-text-brown font-semibold hover:underline">Log in here</a>
      </p>

    </div>
  </div>
</x-app-layout>

{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<x-app-layout>
  <div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-lg border border-[#5e1f12]/10">
      
      <div class="text-center mb-6">
        <h2 class="text-2xl font-bold brand-text-brown">Welcome Back 🍰</h2>
        <p class="text-xs text-gray-500 mt-1">Please log in to manage your orders</p>
      </div>

      <!-- Flash / Validation Errors -->
      @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-xs text-red-600">
          <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown">Password</label>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-gray-500 hover:brand-text-brown hover:underline">
                    Forgot your password?
                </a>
                @endif
            </div>
            <input type="password" id="password" name="password" required
                class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
        </div>

        <x-recaptcha />

        <button type="submit" class="w-full py-3 px-4 brand-bg-brown text-white font-semibold rounded-full shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200">
          Log In
        </button>
      </form>

      <p class="text-center text-xs text-gray-500 mt-6">
        Don't have an account? 
        <a href="{{ route('register') }}" class="brand-text-brown font-semibold hover:underline">Register here</a>
      </p>

    </div>
  </div>
</x-app-layout>

{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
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

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<x-app-layout>
  <div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-lg border border-[#5e1f12]/10">
      
      <!-- Header -->
      <div class="text-center mb-6">
        <div class="w-12 h-12 brand-bg-cream rounded-full flex items-center justify-center mx-auto mb-3 border border-[#5e1f12]/10">
          <i class="fa-solid fa-key brand-text-brown text-lg"></i>
        </div>
        <h2 class="text-2xl font-bold brand-text-brown">Reset Password 🔑</h2>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
          Forgot your password? No problem. Just enter your email address and we will send you a password reset link.
        </p>
      </div>

      <!-- Session Status (e.g., "We have emailed your password reset link!") -->
      @if (session('status'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-xs text-green-700 font-medium">
          {{ session('status') }}
        </div>
      @endif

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

      <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">
            Email Address
          </label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            required 
            autofocus
            placeholder="you@example.com"
            class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" 
          />
        </div>

        <x-recaptcha />

        <button 
          type="submit" 
          class="w-full py-3 px-4 brand-bg-brown text-white font-semibold rounded-full shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200"
        >
          Email Password Reset Link
        </button>
      </form>

      <!-- Back to Login Link -->
      <div class="text-center mt-6 pt-4 border-t border-[#5e1f12]/10">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs text-gray-500 hover:brand-text-brown font-semibold transition">
          <i class="fa-solid fa-arrow-left text-[10px]"></i>
          Back to Login
        </a>
      </div>

    </div>
  </div>
</x-app-layout>

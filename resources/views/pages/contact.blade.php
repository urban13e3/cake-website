<x-app-layout>
    <section class="py-16 brand-bg-cream min-h-screen" style="padding-top: 120px;">
        <div class="max-w-4xl mx-auto px-6">
            
            <!-- Header Section -->
            <div class="mb-10 space-y-3">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
                    Get in touch with us and send us message today!
                </h1>
                <p class="text-gray-600 leading-relaxed text-sm max-w-3xl">
                    We'd love to make your next celebration extra special. Reach out to us with any inquiries, custom cake orders, or feedback!
                </p>
            </div>

            <!-- Success Notification -->
            @if (session('success'))
                <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-lg flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
                </div>
            @endif

            <!-- Contact Form -->
            <form id="contactForm" action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="contactName" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">
                        Full Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="contactName" 
                           name="name" 
                           value="{{ old('name', auth()->user()->name ?? '') }}" 
                           required
                           class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
                    @error('name') <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Email Address -->
                <div>
                    <label for="contactEmail" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">
                        Email Address <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" 
                           id="contactEmail" 
                           name="email" 
                           value="{{ old('email', auth()->user()->email ?? '') }}" 
                           required
                           class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
                    @error('email') <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Phone Number (intl-tel-input) -->
                <div>
                    <label for="custPhone" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">
                        Phone Number <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel" 
                           id="custPhone" 
                           name="phone" 
                           value="{{ old('phone') }}"
                           required
                           class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
                    <input type="hidden" id="custPhoneFull" name="phone_full" value="{{ old('phone_full') }}" />
                    @error('phone') <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    @error('phone_full') <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Message -->
                <div>
                    <label for="contactMessage" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">
                        Message <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="contactMessage" 
                              name="message" 
                              required 
                              rows="4" 
                              placeholder="Drop a message"
                              class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200 resize-none">{{ old('message') }}</textarea>
                    @error('message') <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>

                <x-recaptcha />

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full mt-2 py-3.5 px-4 brand-bg-brown text-white font-semibold rounded-full shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2">
                    Submit
                </button>
            </form>

        </div>
    </section>

    {{-- Script for intl-tel-input integration --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const phoneInput = document.querySelector("#custPhone");
            const phoneFullInput = document.querySelector("#custPhoneFull");
            const form = document.querySelector("#contactForm");

            if (phoneInput && window.intlTelInput) {
                const iti = window.intlTelInput(phoneInput, {
                    initialCountry: "ng",
                    separateDialCode: true,
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
                });

                form.addEventListener('submit', function () {
                    if (phoneFullInput) {
                        phoneFullInput.value = iti.getNumber();
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>

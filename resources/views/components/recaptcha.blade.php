@if (config('services.recaptcha.enabled'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <div>
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        @error('g-recaptcha-response')
            <span class="text-rose-500 text-xs block mt-1">{{ $message }}</span>
        @enderror
    </div>
@endif

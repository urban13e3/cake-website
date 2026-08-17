<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    /**
     * Verify the token with Google. Browser-side widgets can be forged, so this
     * check is deliberately performed on the server before a form is accepted.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! config('services.recaptcha.enabled')) {
            return;
        }

        if (blank($value)) {
            $fail('Please complete the CAPTCHA challenge.');

            return;
        }

        $secret = config('services.recaptcha.secret_key');

        if (blank($secret)) {
            report('reCAPTCHA is enabled but RECAPTCHA_SECRET_KEY is not configured.');
            $fail('CAPTCHA verification is temporarily unavailable. Please try again later.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Throwable $exception) {
            report($exception);
            $fail('CAPTCHA verification is temporarily unavailable. Please try again later.');

            return;
        }

        if (! $response->successful() || ! $response->json('success')) {
            $fail('CAPTCHA verification failed. Please try again.');
        }
    }
}

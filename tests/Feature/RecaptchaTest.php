<?php

use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'services.recaptcha.enabled' => true,
        'services.recaptcha.site_key' => 'test-site-key',
        'services.recaptcha.secret_key' => 'test-secret-key',
    ]);
});

test('contact submissions require a CAPTCHA response when CAPTCHA is enabled', function () {
    $response = $this->from('/contact')->post('/contact', [
        'name' => 'Cake Customer',
        'email' => 'customer@example.com',
        'phone' => '08000000000',
        'message' => 'I would like a birthday cake.',
    ]);

    $response->assertRedirect('/contact');
    $response->assertSessionHasErrors('g-recaptcha-response');
});

test('login rejects a CAPTCHA token Google does not accept', function () {
    Http::fake([
        'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false]),
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => 'customer@example.com',
        'password' => 'password',
        'g-recaptcha-response' => 'invalid-token',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('g-recaptcha-response');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
            && $request['secret'] === 'test-secret-key'
            && $request['response'] === 'invalid-token';
    });
});

<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string',
            'phone_full' => 'nullable|string',
            'message'    => 'required|string|min:5',
            'g-recaptcha-response' => [config('services.recaptcha.enabled') ? 'required' : 'nullable', new Recaptcha],
        ]);

        // Fallback to regular phone if phone_full wasn't formatted by JS
        $fullPhone = $request->input('phone_full') ?: $validated['phone'];

        ContactMessage::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $fullPhone,
            'message' => $validated['message'],
        ]);

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}

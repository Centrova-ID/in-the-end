<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PreRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        $captcha = strtoupper(Str::random(10));
        session(['captcha' => $captcha]);

        return view('home', compact('packages', 'captcha'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:pre_registrations,email',
            'payment' => 'required|string|max:100',
            'captcha' => 'required|string',
            'terms' => 'accepted',
        ], [
            'package_id.required' => 'Please select a package.',
            'package_id.exists' => 'The selected package is invalid.',
            'name.required' => 'Your name is required.',
            'email.required' => 'An e-mail address is required.',
            'email.email' => 'Please enter a valid e-mail address.',
            'email.unique' => 'This e-mail is already pre-registered.',
            'captcha.required' => 'Please enter the captcha code.',
            'terms.accepted' => 'You must agree to the terms of service.',
        ]);

        if (strtoupper($request->captcha) !== session('captcha')) {
            return back()->withErrors(['captcha' => 'Captcha code does not match.'])->withInput();
        }

        PreRegistration::create([
            'package_id' => $validated['package_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'payment' => $validated['payment'],
        ]);

        return redirect()->route('home')->with('success', 'Pre-registration successful! Welcome to the alpha test.');
    }
}

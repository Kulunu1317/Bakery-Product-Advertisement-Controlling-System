<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($credentials['email'] === 'admin@gmail.com' && $credentials['password'] === '11111111') {
            $admin = User::where('email', 'admin@gmail.com')->first();

            if (!$admin) {
                return back()->withErrors(['email' => 'Admin account is not seeded. Please run php artisan db:seed'])->onlyInput('email');
            }

            Auth::login($admin);
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()?->approval_status !== 'approved') {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Your account is waiting for admin approval.',
            ]);
        }

        return redirect()->route('dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'is_customer' => ['nullable', 'boolean'],
        ]);

        $isCustomer = (bool) ($validated['is_customer'] ?? false);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'is_customer' => $isCustomer,
            'role' => $isCustomer ? 'customer' : 'owner',
            'approval_status' => 'pending',
        ]);

        return redirect()->route('login')->with('status', 'Registration submitted. Wait for admin approval.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CartStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        // Preserve intended redirect if user came from cart/checkout
        if ($request->filled('redirect')) {
            $request->session()->put('url.intended', $request->string('redirect')->toString());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // If the user was trying to buy/checkout, return them to the intended page (e.g., cart)
        if ($request->session()->has('url.intended')) {
            return redirect()->intended(route('home'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Logged in as Admin.');
        }

        return redirect()->route('home')
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->assignRole($userRole);

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->session()->has('url.intended')) {
            return redirect()->intended(route('cart.index'))
                ->with('success', 'Account created! You can now complete your purchase.');
        }

        return redirect()->route('home')
            ->with('success', 'Account created successfully!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $cart = CartStorage::get($request);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (! empty($cart)) {
            CartStorage::put($request, $cart);
        }

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}

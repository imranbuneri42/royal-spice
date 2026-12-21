<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Password};
use Illuminate\Support\Str;

class AuthController extends Controller {
    public function __construct(private CartService $cart) {}

    public function showLogin() { return view('auth.login'); }

    public function login(Request $request) {
        $creds = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $oldSession = $request->session()->getId();

        if (!Auth::attempt($creds, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'These credentials do not match our records.']);
        }
        $request->session()->regenerate();
        $this->cart->mergeGuestCart($oldSession, Auth::user());

        if (Auth::user()->isAdmin() || Auth::user()->isStaff()) return redirect()->intended(route('admin.dashboard'));
        return redirect()->intended(route('home'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'password' => 'required|string|min:8|confirmed',
        ]);
        $oldSession = $request->session()->getId();
        $user = User::create($data + ['role' => 'customer']); // password 'hashed' cast se automatically hash hota hai
        Auth::login($user);
        $request->session()->regenerate();
        $this->cart->mergeGuestCart($oldSession, $user);
        return redirect()->route('home')->with('success', 'Account created. Welcome!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been logged out.');
    }

    public function showForgot() { return view('auth.forgot-password'); }

    public function sendResetLink(Request $request) {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));
        // Hamesha same message: koi bata nahi sakta ke email registered hai ya nahi.
        return back()->with('success', 'If that email is registered, a password reset link has been sent. (In local mode, check storage/logs/laravel.log)');
    }

    public function showReset(string $token, Request $request) {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request) {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed']);
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => $password])->setRememberToken(Str::random(60));
            $user->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password reset successfully. Please log in.')
            : back()->withErrors(['email' => 'This reset link is invalid or has expired.']);
    }
}

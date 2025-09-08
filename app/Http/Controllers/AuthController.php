<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Password;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 use Symfony\Component\Mailer\Exception\TransportExceptionInterface; // (if you want graceful email errors)

 
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        // resources/views/Auth/login.blade.php
        return view('Auth.login');
    }

    public function showRegister()
    {
        // resources/views/Auth/signup.blade.php
        return view('Auth.signup');
    }

    public function register(Request $request)
    {
        // validate to "register" bag
        $validated = $request->validateWithBag('register', [
            'name'                  => 'nullable|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'] ?? null,
            'email'    => $validated['email'],
           'password' => $validated['password'], // ensure hashing here unless you have a mutator
            'role'     => 'user',
        ]);

        // log in new user and go home
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Account created successfully. Welcome!');
    }

    public function login(Request $request)
    {
        // validate to "login" bag
        $credentials = $request->validateWithBag('login', [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials'], 'login')
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully');
    }

// app/Http/Controllers/AuthController.php

public function showForgot()
{
    return view('Auth.forgot'); // your forgot form view
}

public function emailResetLink(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    // This sends the reset email
    $status = Password::sendResetLink(
        $request->only('email')
    );

    // Handle throttling and user-not-found internally
    return $status === Password::RESET_LINK_SENT
        ? back()->with('status', __($status))
        : back()->withErrors(['email' => __($status)]);
}

public function showResetForm(Request $request, string $token)
{
    // email comes on query string from the email link
    return view('Auth.reset', [
        'token' => $token,
        'email' => $request->query('email')
    ]);
}

public function reset(Request $request)
{
    $request->validate([
        'token'    => 'required',
        'email'    => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user) use ($request) {
            // If you ALREADY hash in your User model via a mutator, you can assign $request->password directly
            // Otherwise, use Hash::make:
            $user->password = $request->password;


            $user->setRememberToken(Str::random(60));
            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('success', __($status))
        : back()->withErrors(['email' => __($status)])->withInput();
}

// app/Http/Controllers/AuthController.php

public function showChangePassword()
{
    return view('Auth.change-password'); // file at resources/views/Auth/change-password.blade.php
}

public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => ['required', 'current_password'],
        'password'         => ['required', 'string', 'min:6', 'confirmed'],
    ]);

    $user = $request->user();
    $user->password = $request->password;
    $user->save();

    return back()->with('success', 'Password updated successfully.');
}



}

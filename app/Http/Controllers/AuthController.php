<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showAuth()
    {
        return view('Auth.auth'); // or 'auth.auth' if your folder is lowercase
    }

    public function register(Request $request)
    {
        // Send validation errors to the "register" bag
        $request->validateWithBag('register', [
            'name'     => 'nullable|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // hashed in model
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('auth', ['show' => 'login'])
     ->with('success', 'Account created successfully. Please log in.');
    }

    public function login(Request $request)
    {
        // Send validation errors to the "login" bag
        $credentials = $request->validateWithBag('login', [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Welcome back!');
        }

        // Authentication failure goes to the "login" bag
        return back()
            ->withErrors(['email' => 'Invalid credentials'], 'login')
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth')->with('success', 'Logged out successfully');
    }
}

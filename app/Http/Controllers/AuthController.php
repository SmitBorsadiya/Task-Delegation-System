<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid Credentials.'
        ])->withInput();
    }

    public function registerIndex()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:20'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (User::where('email', $validated['email'])->exists()) {
            return back()->withErrors([
                'email' => 'User with this email already exixts.'
            ])->withInput();
        }

        $validated['role_id'] = Role::where('name', 'member')->first()?->id;
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();

        return redirect()->route('login.index');
    }
}

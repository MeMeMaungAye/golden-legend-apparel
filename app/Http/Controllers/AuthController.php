<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showUserLogin()
    {
        return view('auth.userlogin');
    }

    public function showAdminLogin()
    {
        return view('auth.adminlogin');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function userLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                Auth::logout();
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Admin account ဖြစ်နေပါတယ်၊ Admin Login ကနေ ဝင်ပါ။']);
            }

            return redirect()->intended(route('user.dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email သို့မဟုတ် Password မှားယွင်းနေပါသည်။']);
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'ဤ Account သည် Admin ဝင်ခွင့် မရှိပါ။']);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Admin Email သို့မဟုတ် Password မှားယွင်းနေပါသည်။']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name'      => ['required', 'string', 'max:100'],
            'last_name'       => ['required', 'string', 'max:100'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'        => ['required', 'string', 'min:6', 'confirmed'],
            'preferred_style' => ['nullable', 'string', 'max:100'],
            'size_preference' => ['nullable', 'string', 'max:50'],
        ]);

        $user = User::create([
            'name'            => trim($validated['first_name'] . ' ' . $validated['last_name']),
            'email'           => $validated['email'],
            'password'        => Hash::make($validated['password']),
            'role'            => 'user',
            'phone'           => $validated['phone'] ?? null,
            'preferred_style' => $validated['preferred_style'] ?? null,
            'size_preference' => $validated['size_preference'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $isAdmin
            ? redirect()->route('admin.login')
            : redirect()->route('login');
    }
}
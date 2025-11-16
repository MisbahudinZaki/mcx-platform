<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Proses login user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🔹 Redirect berdasarkan role user
            return match ($user->role) {
                'obn'    => redirect()->route('obn.dashboard'),
                'bu'     => redirect()->route('bu.dashboard'),
                'tsc'    => redirect()->route('tsc.dashboard'),
                'kln-bd' => redirect()->route('kln-bd.dashboard'),
                'kln-tm' => redirect()->route('kln-tm.dashboard'),
                default  => redirect()->route('login'),
            };
        }

        // 🔸 Gagal login
        return back()->with([
            'modal' => [
                'title' => 'Login Failed',
                'message' => 'Please make sure your username or password is correct.',
                'button' => 'OK'
            ]
        ])->onlyInput('username');
    }

    /**
     * Logout user dan reset session
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

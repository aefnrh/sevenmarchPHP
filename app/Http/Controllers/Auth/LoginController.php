<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Log activity
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'login',
                'table_name' => 'users',
                'record_id' => $user->id,
                'new_values' => ['role' => $user->role, 'email' => $user->email],
                'ip_address' => $request->ip(),
            ]);

            return redirect()->intended($this->redirectPath($user))
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi salah.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'table_name' => 'users',
                'record_id' => $user->id,
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Anda telah keluar dari sistem.');
    }

    protected function redirectPath($user)
    {
        return $user->isAdmin() ? '/admin' : '/doctor';
    }
}
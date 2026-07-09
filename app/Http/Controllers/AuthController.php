<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TblUser;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
{
    return view('login', [
        'role' => $request->is('login/admin') ? 'admin' : 'anggota'
    ]);
}

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = TblUser::where('email', $credentials['email'])->first();

        if ($user && $user->password === $credentials['password']) {
            Auth::login($user);
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Login gagal.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('welcome');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index', [
            'title' => 'E-VOSI BBKK | Login',
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ], [
            'login.required' => 'Email atau NIP harus diisi.',
            'password.required' => 'Password harus diisi.',
        ]);

        $loginType = filter_var($validatedData['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nip';

        $user = User::where($loginType, $validatedData['login'])->first();

        if ($user) {
            if ($loginType === 'email' && $user->role !== 'admin') {
                return back()->withErrors(['Akun pemilih (voter) harus login menggunakan NIP.'])->withInput(['login' => $request->login]);
            }
            if ($loginType === 'nip' && $user->role !== 'voter') {
                return back()->withErrors(['Akun admin harus login menggunakan Email.'])->withInput(['login' => $request->login]);
            }
        }

        if ($user && Hash::check($validatedData['password'], $user->password)) {
            Auth::login($user);

            $request->session()->put('userRole', $user->role);

            if ($user->role === 'admin') {
                return redirect()->route('dashboard.index');
            } elseif ($user->role === 'voter') {
                return redirect()->route('voter.selectCategory');
            } else {
                Auth::logout();

                return back()->withErrors(['Peran pengguna tidak valid.'])->withInput(['login' => $request->login]);
            }
        }

        return back()->withErrors(['Periksa kembali Email/NIP dan password yang anda masukkan.'])->withInput($request->only('login'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->flush();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

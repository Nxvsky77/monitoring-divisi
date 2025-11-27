<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::with('division')->where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('error', 'Username atau password salah.');
        }

        $request->session()->put([
            'user_id'     => $user->id,
            'username'    => $user->username,
            'name'        => $user->name,
            'role'        => $user->role,
            'division_id' => $user->division_id,
        ]);

        if ($user->role === 'komisaris') {
            return redirect()->route('dashboard.komisaris');
        }

        return redirect()->route('dashboard.divisi');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}

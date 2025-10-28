<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // show login page
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // handle login post
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // find user by email
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        // check password
        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password'])->withInput();
        }

        // Successful: store necessary info in session
        // Keep session keys minimal (user id, name, role if needed)
        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        // optional: Session::put('user_role', $user->role);

        // regenerate session id to prevent fixation
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // logout
    public function logout(Request $request)
    {
        // remove session items
        $request->session()->forget(['user_id', 'user_name', 'user_role']);
        // invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
}

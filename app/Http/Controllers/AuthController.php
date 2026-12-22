<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'login_as' => 'required|in:admin,user',
        ]);

        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withInput($request->only('email', 'login_as'))
                ->withErrors(['email' => 'Invalid username or password.']);
        }

        // The chosen tab (Admin / User) must match the account's role
        if (Auth::user()->role !== $data['login_as']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withInput($request->only('email', 'login_as'))
                ->withErrors(['email' => 'This account is not a ' . $data['login_as'] . ' account.']);
        }

        $request->session()->regenerate();
        return redirect()->route($data['login_as'] === 'admin' ? 'admin.dashboard' : 'user.home')
            ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'contact'  => 'required|digits_between:10,15',
            'password' => 'required|min:6|confirmed',
        ]);
        $data['role'] = 'user';
        $user = User::create($data);
        Auth::login($user);
        return redirect()->route('user.home')->with('success', 'Registration successful. Welcome to the spa!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}

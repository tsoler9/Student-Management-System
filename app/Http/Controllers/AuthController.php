<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();

        $response = redirect()->intended(
            Auth::user()->role === 'admin'
                ? route('courses.index')
                : route('students.index')
        );

        // Save email in cookie for 30 days if Remember Me is checked
        if ($remember) {
            $response->withCookie(cookie('remembered_email', $request->email, 60 * 24 * 30));
        } else {
            $response->withoutCookie('remembered_email');
        }

        return $response;
        }

    return back()->withErrors([
        'email' => 'The credentials you provided do not match our records.',
    ])->withInput(['email']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role'     => 'user', // default role
    ]);

    Auth::login($user);

    return redirect()->route('students.index');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('login');
    }
}



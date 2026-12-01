<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/*
| Login / registration. Ported from Laravel 5.2's AuthenticatesAndRegistersUsers
| trait (removed from the framework) keeping the same views, rules and redirects.
*/
class AuthController extends Controller
{
    /** Where to redirect users after login / registration. */
    protected $redirectTo = '/';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $key = 'login|'.strtolower((string) $request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in '.RateLimiter::availableIn($key).' seconds.',
            ]);
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            return redirect()->intended(url($this->redirectTo));
        }

        RateLimiter::hit($key, 60);

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255|min:5',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:5|alpha_num|confirmed',
            'dob' => 'required|date|before:-12 years',
            'pp' => 'required|'.self::IMAGE_RULE,
        ]);

        $user = User::create([
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'name' => $data['name'],
            'dob' => $data['dob'],
            'pp' => $this->storePicture($request->file('pp'), 'users'),
            // Self-registration always creates a member; the role is not taken from the form.
            'role' => 'member',
        ]);

        $user->roles()->attach(Role::where('name', 'member')->first());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect(url($this->redirectTo));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(url('/'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Akili;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Students sign in with a username: many children have no phone of their own.
 */
class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $data = $request->validate(['login' => ['required', 'string', 'max:30'], 'password' => ['required', 'string']]);
        $login = trim($data['login']);
        $field = preg_match('/^[+\d\s]{9,}$/', $login) ? 'phone' : 'username';
        $value = $field === 'phone' ? User::normalisePhone($login) : mb_strtolower($login);

        if (! Auth::attempt([$field => $value, 'password' => $data['password']], true)) {
            return back()->withErrors(['login' => __('The username or password is wrong.')])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username'))),
            'phone' => filled($request->input('phone')) ? User::normalisePhone($request->input('phone')) : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'regex:/^[a-z0-9_]{3,20}$/', Rule::unique('users', 'username')],
            'curriculum' => ['required', Rule::in(array_keys(config('akili.curricula')))],
            'level' => ['required', Rule::in(array_keys(config('akili.curricula.'.$request->input('curriculum').'.levels', [])))],
            'school' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'regex:/^0[67]\d{8}$/', Rule::unique('users', 'phone')],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->phoneMessages() + [
            'username.regex' => __('3 to 20 small letters, numbers or _ only.'),
            'username.unique' => __('This username is taken. Try another one.'),
        ]);

        $validated['school'] = filled($validated['school'] ?? null) ? trim($validated['school']) : null;
        $validated['avatar'] = Akili::AVATARS[array_rand(Akili::AVATARS)];
        $user = User::create($validated);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', __('Welcome, :name!', ['name' => $user->name]));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Akili;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('account.edit', ['user' => $this->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->user();
        $request->merge(['phone' => filled($request->input('phone')) ? User::normalisePhone($request->input('phone')) : null]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'curriculum' => ['required', Rule::in(array_keys(config('akili.curricula')))],
            'level' => ['required', Rule::in(array_keys(config('akili.curricula.'.$request->input('curriculum').'.levels', [])))],
            'school' => ['nullable', 'string', 'max:120'],
            'avatar' => ['required', Rule::in(Akili::AVATARS)],
            'phone' => ['nullable', 'regex:/^0[67]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
        ], $this->phoneMessages());
        $data['school'] = filled($data['school'] ?? null) ? trim($data['school']) : null;
        $user->update($data);

        return back()->with('status', __('Your details are saved.'));
    }

    public function password(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $this->user()->update(['password' => $request->input('password')]);

        return back()->with('status', __('Your password is changed.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['delete_password' => ['required', 'current_password']]);
        $user = $this->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __('Your account is deleted.'));
    }
}

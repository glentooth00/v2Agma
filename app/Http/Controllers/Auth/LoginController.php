<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::withTrashed()
            ->select(['id', 'email', 'password', 'status', 'role', 'allowed_pages', 'deleted_at'])
            ->where('email', $credentials['email'])
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        if ($user->trashed()) {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->with('account_error', 'Your account has been removed. Please contact your administrator.');
        }

        if ($user->status !== 'active') {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->with('account_error', 'Your account has been disabled. Please contact your administrator.');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        $fallbackRoute = $user->firstAccessibleRoute();

        if ($fallbackRoute === null) {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->with('account_error', 'Your account does not have access to any pages yet. Please contact your administrator.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route($fallbackRoute);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'You have been logged out successfully.');
    }
}

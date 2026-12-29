<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordResetRequestController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::withTrashed()
            ->select(['id', 'email', 'status', 'deleted_at'])
            ->where('email', $email)
            ->first();

        if ($user && $user->trashed()) {
            return redirect()
                ->route('password.request')
                ->withInput($request->only('email'))
                ->with('account_error', 'Your account has been removed. Please contact your administrator.');
        }

        if ($user && $user->status !== 'active') {
            return redirect()
                ->route('password.request')
                ->withInput($request->only('email'))
                ->with('account_error', 'Your account has been disabled. Please contact your administrator.');
        }

        if ($user) {
            $hasPending = PasswordResetRequest::query()
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->exists();

            if (! $hasPending) {
                PasswordResetRequest::create([
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'reason' => filled($validated['reason'] ?? null) ? trim($validated['reason']) : null,
                    'status' => 'pending',
                ]);
            }
        }

        return redirect()
            ->route('password.request')
            ->with('status', 'Your password change request has been sent to the administrators. They will update your password shortly.');
    }
}

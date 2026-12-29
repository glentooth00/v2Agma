<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layout.app', ['title' => 'System Settings'])]
class SystemSettings extends Component
{
    public string $name = '';

    public string $email = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->name = trim($validated['name']);
        $user->email = strtolower(trim($validated['email']));
        $user->save();

        $this->name = $user->name;
        $this->email = $user->email;

        $this->dispatch('settings-toast', type: 'success', message: 'Profile updated successfully.');
    }

    public function updatePassword(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $this->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->resetValidation();

        $this->dispatch('settings-toast', type: 'success', message: 'Password updated successfully.');
    }

    public function render(): View
    {
        return view('livewire.settings.system-settings', [
            'user' => Auth::user(),
        ]);
    }
}

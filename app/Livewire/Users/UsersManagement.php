<?php

namespace App\Livewire\Users;

use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layout.app', ['title' => 'User Management'])]
class UsersManagement extends Component
{
    public bool $showCreateUserModal = false;

    public string $search = '';

    public string $statusFilter = '';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $status = 'active';

    public string $role = 'user';

    /** @var array<int, string> */
    public array $allowedPages = ['dashboard'];

    public ?int $editingUserId = null;

    public string $editName = '';

    public string $editEmail = '';

    public string $editStatus = 'active';

    public string $editRole = 'user';

    /** @var array<int, string> */
    public array $editAllowedPages = [];

    public string $newPassword = '';

    public ?int $deletingUserId = null;

    public string $deletingUserName = '';

    public string $deletingUserEmail = '';

    public ?int $resetRequestId = null;

    public string $resetRequestUserName = '';

    public string $resetRequestUserEmail = '';

    public string $resetNewPassword = '';

    public string $resetNewPassword_confirmation = '';

    public function render(): View
    {
        $allUsers = User::withTrashed()
            ->select([
                'id',
                'name',
                'email',
                'status',
                'role',
                'allowed_pages',
                'created_at',
                'deleted_at',
            ])
            ->latest('id')
            ->get();

        $activeRecords = $allUsers->whereNull('deleted_at');
        $totalUsers = $activeRecords->count();
        $activeUsers = $activeRecords->where('status', 'active')->count();
        $disabledUsers = $activeRecords->where('status', 'disabled')->count();
        $removedUsers = $allUsers->whereNotNull('deleted_at')->count();

        $users = match ($this->statusFilter) {
            'active' => $activeRecords->where('status', 'active'),
            'disabled' => $activeRecords->where('status', 'disabled'),
            'removed' => $allUsers->whereNotNull('deleted_at'),
            default => $activeRecords,
        };

        $search = strtolower(trim($this->search));

        if ($search !== '') {
            $users = $users->filter(function (User $user) use ($search): bool {
                return str_contains(strtolower($user->name), $search)
                    || str_contains(strtolower($user->email), $search);
            });
        }

        $resetRequests = PasswordResetRequest::query()
            ->select(['id', 'user_id', 'email', 'reason', 'status', 'created_at'])
            ->with('user:id,name,email,status,deleted_at')
            ->where('status', 'pending')
            ->latest('id')
            ->get();

        return view('livewire.users.users-management', [
            'users' => $users->values(),
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'disabledUsers' => $disabledUsers,
            'removedUsers' => $removedUsers,
            'currentUserId' => Auth::id(),
            'availablePages' => User::AVAILABLE_PAGES,
            'resetRequests' => $resetRequests,
        ]);
    }

    public function openCreateUserModal(): void
    {
        $this->resetValidation();
        $this->reset(['name', 'email', 'password', 'password_confirmation']);
        $this->status = 'active';
        $this->role = 'user';
        $this->allowedPages = ['dashboard'];
        $this->showCreateUserModal = true;
    }

    public function closeCreateUserModal(): void
    {
        $this->showCreateUserModal = false;
        $this->resetValidation();
    }

    public function selectAllPages(string $target = 'create'): void
    {
        $allKeys = array_keys(User::AVAILABLE_PAGES);

        if ($target === 'edit') {
            $this->editAllowedPages = $allKeys;
        } else {
            $this->allowedPages = $allKeys;
        }
    }

    public function clearAllPages(string $target = 'create'): void
    {
        if ($target === 'edit') {
            $this->editAllowedPages = [];
        } else {
            $this->allowedPages = [];
        }
    }

    public function saveUser(): void
    {
        $validPageKeys = array_keys(User::AVAILABLE_PAGES);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'status' => ['required', 'in:active,disabled'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'allowedPages' => $this->role === 'user'
                ? ['required', 'array', 'min:1']
                : ['nullable', 'array'],
            'allowedPages.*' => ['string', Rule::in($validPageKeys)],
        ];

        $validated = $this->validate($rules, [
            'email.unique' => $this->emailConflictMessage($this->email),
            'allowedPages.required' => 'Please select at least one page for this user.',
            'allowedPages.min' => 'Please select at least one page for this user.',
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
            'role' => $validated['role'],
            'allowed_pages' => $validated['role'] === 'admin'
                ? null
                : array_values(array_unique($validated['allowedPages'] ?? [])),
        ]);

        $this->showCreateUserModal = false;
        $this->reset(['name', 'email', 'password', 'password_confirmation']);
        $this->status = 'active';
        $this->role = 'user';
        $this->allowedPages = ['dashboard'];
        $this->resetValidation();

        $this->dispatch('user-created');
    }

    public function editUser(int $id): void
    {
        $user = User::query()
            ->select(['id', 'name', 'email', 'status', 'role', 'allowed_pages'])
            ->findOrFail($id);

        $this->editingUserId = $user->id;
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editStatus = $user->status;
        $this->editRole = $user->role ?? 'user';
        $this->editAllowedPages = $user->isAdmin()
            ? array_keys(User::AVAILABLE_PAGES)
            : array_values($user->allowed_pages ?? []);
        $this->newPassword = '';

        $this->resetValidation();
        $this->dispatch('open-dialog-edit-user');
    }

    public function updateUser(): void
    {
        if (! $this->editingUserId) {
            return;
        }

        $user = User::findOrFail($this->editingUserId);
        $validPageKeys = array_keys(User::AVAILABLE_PAGES);

        $validated = $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editEmail' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'editStatus' => ['required', 'in:active,disabled'],
            'editRole' => ['required', 'in:admin,user'],
            'editAllowedPages' => $this->editRole === 'user'
                ? ['required', 'array', 'min:1']
                : ['nullable', 'array'],
            'editAllowedPages.*' => ['string', Rule::in($validPageKeys)],
            'newPassword' => ['nullable', 'string', 'min:8'],
        ], [
            'editEmail.unique' => $this->emailConflictMessage($this->editEmail, $user->id),
            'editAllowedPages.required' => 'Please select at least one page for this user.',
            'editAllowedPages.min' => 'Please select at least one page for this user.',
        ]);

        if ($user->id === Auth::id() && $validated['editStatus'] !== 'active') {
            $this->addError('editStatus', 'You cannot disable your own account.');

            return;
        }

        if ($user->id === Auth::id() && $user->isAdmin() && $validated['editRole'] !== 'admin') {
            $this->addError('editRole', 'You cannot remove your own admin role.');

            return;
        }

        $user->name = trim($validated['editName']);
        $user->email = strtolower(trim($validated['editEmail']));
        $user->status = $validated['editStatus'];
        $user->role = $validated['editRole'];
        $user->allowed_pages = $validated['editRole'] === 'admin'
            ? null
            : array_values(array_unique($validated['editAllowedPages'] ?? []));

        $passwordChanged = ! empty($validated['newPassword']);

        if ($passwordChanged) {
            $user->password = Hash::make($validated['newPassword']);
        }

        $user->save();

        if ($user->status !== 'active' || ($passwordChanged && $user->id !== Auth::id())) {
            $this->revokeUserSessions($user->id);
        }

        $this->reset(['editingUserId', 'editName', 'editEmail', 'newPassword', 'editAllowedPages']);
        $this->editStatus = 'active';
        $this->editRole = 'user';
        $this->resetValidation();

        $this->dispatch('close-dialog-edit-user');
        $this->dispatch('user-toast', type: 'success', message: 'User account updated successfully.');
    }

    public function toggleUserStatus(int $id): void
    {
        $user = User::query()
            ->select(['id', 'name', 'status'])
            ->findOrFail($id);

        if ($user->id === Auth::id()) {
            $this->dispatch('user-toast', type: 'error', message: 'You cannot disable your own account.');

            return;
        }

        $newStatus = $user->status === 'active' ? 'disabled' : 'active';
        $user->status = $newStatus;
        $user->save();

        if ($newStatus === 'disabled') {
            $this->revokeUserSessions($user->id);
        }

        $message = $newStatus === 'active'
            ? "{$user->name} has been enabled."
            : "{$user->name} has been disabled.";

        $this->dispatch('user-toast', type: 'success', message: $message);
    }

    public function confirmDeleteUser(int $id): void
    {
        $user = User::query()
            ->select(['id', 'name', 'email'])
            ->findOrFail($id);

        if ($user->id === Auth::id()) {
            $this->dispatch('user-toast', type: 'error', message: 'You cannot remove your own account.');

            return;
        }

        $this->deletingUserId = $user->id;
        $this->deletingUserName = $user->name;
        $this->deletingUserEmail = $user->email;

        $this->dispatch('open-dialog-delete-user');
    }

    public function deleteUser(): void
    {
        if (! $this->deletingUserId) {
            return;
        }

        $user = User::query()
            ->select(['id', 'name'])
            ->findOrFail($this->deletingUserId);

        if ($user->id === Auth::id()) {
            $this->dispatch('close-dialog-delete-user');
            $this->dispatch('user-toast', type: 'error', message: 'You cannot remove your own account.');

            return;
        }

        $this->revokeUserSessions($user->id);
        $user->delete();

        $deletedName = $user->name;
        $this->reset(['deletingUserId', 'deletingUserName', 'deletingUserEmail']);

        $this->dispatch('close-dialog-delete-user');
        $this->dispatch('user-toast', type: 'success', message: "{$deletedName} has been removed.");
    }

    public function restoreUser(int $id): void
    {
        $user = User::onlyTrashed()
            ->select(['id', 'name', 'status', 'deleted_at'])
            ->findOrFail($id);

        $user->restore();
        $user->status = 'active';
        $user->save();

        $this->dispatch('user-toast', type: 'success', message: "{$user->name} has been restored and enabled.");
    }

    public function openResetPasswordModal(int $requestId): void
    {
        $resetRequest = PasswordResetRequest::query()
            ->with('user:id,name,email,status,deleted_at')
            ->where('status', 'pending')
            ->findOrFail($requestId);

        $this->resetValidation();
        $this->resetRequestId = $resetRequest->id;
        $this->resetRequestUserName = $resetRequest->user?->name ?? 'Unknown User';
        $this->resetRequestUserEmail = $resetRequest->email;
        $this->resetNewPassword = '';
        $this->resetNewPassword_confirmation = '';

        $this->dispatch('open-dialog-reset-request');
    }

    public function fulfillResetRequest(): void
    {
        if (! $this->resetRequestId) {
            return;
        }

        $validated = $this->validate([
            'resetNewPassword' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $resetRequest = PasswordResetRequest::query()
            ->where('status', 'pending')
            ->findOrFail($this->resetRequestId);

        $user = User::query()->find($resetRequest->user_id);

        if (! $user || ! $user->isActive()) {
            $this->addError('resetNewPassword', 'This user account is no longer active.');

            return;
        }

        $user->password = Hash::make($validated['resetNewPassword']);
        $user->save();

        $resetRequest->update([
            'status' => 'completed',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        if ($user->id !== Auth::id()) {
            $this->revokeUserSessions($user->id);
        }

        $targetName = $user->name;
        $this->reset([
            'resetRequestId',
            'resetRequestUserName',
            'resetRequestUserEmail',
            'resetNewPassword',
            'resetNewPassword_confirmation',
        ]);
        $this->resetValidation();

        $this->dispatch('close-dialog-reset-request');
        $this->dispatch('user-toast', type: 'success', message: "Password updated for {$targetName}.");
    }

    public function dismissResetRequest(int $requestId): void
    {
        $resetRequest = PasswordResetRequest::query()
            ->where('status', 'pending')
            ->findOrFail($requestId);

        $resetRequest->update([
            'status' => 'dismissed',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        $this->dispatch('user-toast', type: 'success', message: 'Password reset request dismissed.');
    }

    private function revokeUserSessions(int $userId): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $userId)
                ->delete();
        }
    }

    private function emailConflictMessage(string $email, ?int $ignoreId = null): string
    {
        $existing = User::onlyTrashed()
            ->where('email', strtolower(trim($email)))
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($existing) {
            return 'A removed user already uses this email. Restore that account from the Removed filter instead.';
        }

        return 'This email address is already registered.';
    }
}

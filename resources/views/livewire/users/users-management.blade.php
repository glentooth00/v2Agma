<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Manage users
            </h1>
            <p class="mt-1 text-sm text-[#5F6368]">
                Manage accounts that can sign in to AGMA One with their email address.
            </p>
        </div>

        <button
            type="button"
            wire:click="openCreateUserModal"
            class="inline-flex h-10 w-fit items-center justify-center gap-2 rounded-full bg-[#1A73E8] px-5 text-sm font-medium text-white transition hover:bg-[#1557B0] hover:shadow-sm"
        >
            <x-lucide-user-plus class="size-4" />
            Add user
        </button>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                    <x-lucide-users class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">All accounts</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($totalUsers) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Total users</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                    <x-lucide-user-check class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Active</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($activeUsers) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Can sign in</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                    <x-lucide-user-round-x class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Disabled</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($disabledUsers) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Access paused</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#FCE8E6] text-[#D93025]">
                    <x-lucide-trash-2 class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Removed</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($removedUsers) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Removed accounts</p>
        </div>

    </div>

    {{-- PENDING PASSWORD RESET REQUESTS --}}
    @if ($resetRequests->isNotEmpty())
        <section class="overflow-hidden rounded-2xl border border-[#F6E3A6] bg-white">
            <div class="flex flex-col justify-between gap-2 border-b border-[#F6E3A6]/70 bg-[#FEF7E0]/60 px-6 py-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                        <x-lucide-key-round class="size-4" />
                    </div>
                    <div>
                        <h2 class="text-sm font-medium text-[#202124]">
                            Password reset requests
                        </h2>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            Users who requested a password change from an administrator
                        </p>
                    </div>
                </div>
                <span class="w-fit rounded-full bg-[#B06000] px-2.5 py-0.5 text-xs font-medium text-white tabular-nums">
                    {{ $resetRequests->count() }} pending
                </span>
            </div>

            <div class="divide-y divide-[#E8EAED]">
                @foreach ($resetRequests as $req)
                    <div wire:key="reset-req-{{ $req->id }}" class="flex flex-col justify-between gap-3 px-6 py-4 sm:flex-row sm:items-center">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-medium text-[#202124]">
                                    {{ $req->user?->name ?? 'Unknown User' }}
                                </p>
                                <span class="text-xs text-[#5F6368]">{{ $req->email }}</span>
                            </div>
                            @if (filled($req->reason))
                                <p class="mt-1 text-xs text-[#3C4043]">
                                    “{{ $req->reason }}”
                                </p>
                            @endif
                            <p class="mt-1 text-[11px] text-[#80868B]">
                                Requested {{ $req->created_at?->diffForHumans() }} ({{ $req->created_at?->format('M d, Y h:i A') }})
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                wire:click="openResetPasswordModal({{ $req->id }})"
                                class="inline-flex h-8 items-center gap-1.5 rounded-full bg-[#1A73E8] px-3.5 text-xs font-medium text-white transition hover:bg-[#1557B0]"
                            >
                                <x-lucide-key-round class="size-3.5" />
                                Set password
                            </button>

                            <button
                                type="button"
                                wire:click="dismissResetRequest({{ $req->id }})"
                                class="inline-flex h-8 items-center rounded-full border border-[#DADCE0] bg-white px-3.5 text-xs font-medium text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]"
                            >
                                Dismiss
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- MAIN CONTENT --}}
    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

        {{-- TABLE HEADER --}}
        <div class="flex flex-col justify-between gap-4 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    User accounts
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Only accounts with an active status can log in to the console.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative">
                    <x-lucide-search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search name or email..."
                        class="h-10 w-full rounded-full border border-[#DADCE0] bg-[#F8F9FA] pl-9 pr-4 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:bg-white focus:ring-2 focus:ring-[#1A73E8]/20 sm:w-64"
                    />
                </div>

                <select
                    wire:model.live="statusFilter"
                    class="h-10 rounded-full border border-[#DADCE0] bg-white px-4 text-sm text-[#3C4043] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                >
                    <option value="">All users</option>
                    <option value="active">Active</option>
                    <option value="disabled">Disabled</option>
                    <option value="removed">Removed</option>
                </select>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Email address</th>
                        <th class="px-6 py-3">Role &amp; access</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Created</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse ($users as $user)
                        @php
                            $initials = collect(explode(' ', trim($user->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                            $isSelf = $user->id === $currentUserId;
                            $isRemoved = $user->trashed();
                        @endphp

                        <tr wire:key="user-{{ $user->id }}" class="transition hover:bg-[#F8F9FA]">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-xs font-medium text-[#1967D2]">
                                        {{ $initials ?: '?' }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="font-medium text-[#202124]">
                                                {{ $user->name }}
                                            </p>
                                            @if ($isSelf)
                                                <span class="rounded-full bg-[#E8F0FE] px-2 py-0.5 text-[10px] font-medium text-[#1967D2]">
                                                    You
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-[#5F6368]">System user</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-3.5 text-[#5F6368]">
                                {{ $user->email }}
                            </td>

                            <td class="px-6 py-3.5">
                                @if ($user->isAdmin())
                                    <div class="flex flex-col gap-0.5">
                                        <span class="inline-flex w-fit items-center gap-1 rounded-full bg-[#E8F0FE] px-2.5 py-0.5 text-[11px] font-medium text-[#1967D2]">
                                            <x-lucide-shield-check class="size-3" />
                                            Admin
                                        </span>
                                        <span class="pl-1 text-[11px] text-[#5F6368]">All pages</span>
                                    </div>
                                @else
                                    @php
                                        $pageCount = count($user->allowed_pages ?? []);
                                        $pageLabels = collect($user->allowed_pages ?? [])
                                            ->map(fn (string $key): string => $availablePages[$key]['label'] ?? $key)
                                            ->implode(', ');
                                    @endphp
                                    <div class="flex flex-col gap-0.5" title="{{ $pageLabels }}">
                                        <span class="inline-flex w-fit items-center rounded-full bg-[#F1F3F4] px-2.5 py-0.5 text-[11px] font-medium text-[#3C4043]">
                                            User
                                        </span>
                                        <span class="pl-1 text-[11px] text-[#5F6368]">
                                            {{ $pageCount }} {{ Str::plural('page', $pageCount) }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-3.5">
                                @if ($isRemoved)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FCE8E6] px-2.5 py-1 text-[11px] font-medium text-[#C5221F]">
                                        <span class="size-1.5 rounded-full bg-[#D93025]"></span>
                                        Removed
                                    </span>
                                @elseif ($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-2.5 py-1 text-[11px] font-medium text-[#137333]">
                                        <span class="size-1.5 rounded-full bg-[#1E8E3E]"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FEF7E0] px-2.5 py-1 text-[11px] font-medium text-[#B06000]">
                                        <span class="size-1.5 rounded-full bg-[#F9AB00]"></span>
                                        Disabled
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-3.5 text-[#5F6368]">
                                {{ $user->created_at?->format('M d, Y') ?? '—' }}
                            </td>

                            <td class="px-6 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($isRemoved)
                                        <button
                                            type="button"
                                            wire:click="restoreUser({{ $user->id }})"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F0FE] px-3 py-1.5 text-xs font-medium text-[#1967D2] transition hover:bg-[#D2E3FC]"
                                        >
                                            <x-lucide-rotate-ccw class="size-3.5" />
                                            Restore
                                        </button>
                                    @else
                                        @if (! $isSelf)
                                            <button
                                                type="button"
                                                wire:click="toggleUserStatus({{ $user->id }})"
                                                wire:loading.attr="disabled"
                                                title="{{ $user->status === 'active' ? 'Disable account' : 'Enable account' }}"
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium transition {{ $user->status === 'active' ? 'text-[#B06000] hover:bg-[#FEF7E0]' : 'text-[#137333] hover:bg-[#E6F4EA]' }}"
                                            >
                                                @if ($user->status === 'active')
                                                    <x-lucide-user-x class="size-3.5" />
                                                    Disable
                                                @else
                                                    <x-lucide-user-check class="size-3.5" />
                                                    Enable
                                                @endif
                                            </button>
                                        @endif

                                        <button
                                            type="button"
                                            title="Edit user"
                                            wire:click="editUser({{ $user->id }})"
                                            class="flex h-8 w-8 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]"
                                        >
                                            <x-lucide-pencil class="size-4" />
                                        </button>

                                        @if (! $isSelf)
                                            <button
                                                type="button"
                                                title="Remove user"
                                                wire:click="confirmDeleteUser({{ $user->id }})"
                                                class="flex h-8 w-8 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#FCE8E6] hover:text-[#D93025]"
                                            >
                                                <x-lucide-trash-2 class="size-4" />
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                    <x-lucide-users class="size-5" />
                                </div>
                                <p class="mt-3 text-sm font-medium text-[#202124]">
                                    No users found
                                </p>
                                <p class="mt-1 text-xs text-[#5F6368]">
                                    Try adjusting your search or filter, or add a new user account.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#E8EAED] px-6 py-3.5">
            <p class="text-xs text-[#5F6368]">
                Showing <span class="font-medium text-[#202124]">{{ $users->count() }}</span>
                {{ Str::plural('user', $users->count()) }}
            </p>
        </div>

        {{-- SHARED EDIT USER DIALOG --}}
        <x-ui.dialog id="edit-user">
            <x-ui.dialog-content class="rounded-3xl border-[#DADCE0] sm:max-w-[460px]">
                <x-ui.dialog-header>
                    <x-ui.dialog-title class="font-medium text-[#202124]">
                        Edit user account
                    </x-ui.dialog-title>
                    <x-ui.dialog-description class="text-[#5F6368]">
                        Update user details, login email, optional password, and account status.
                    </x-ui.dialog-description>
                </x-ui.dialog-header>

                <form wire:submit="updateUser" class="space-y-4">
                    <div class="grid gap-1.5">
                        <x-ui.label for="editName" class="text-xs font-medium text-[#5F6368]">Full name</x-ui.label>
                        <x-ui.input id="editName" wire:model="editName" placeholder="Full name" class="rounded-lg border-[#DADCE0]" />
                        @error('editName')
                            <p class="text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-1.5">
                        <x-ui.label for="editEmail" class="text-xs font-medium text-[#5F6368]">Email address</x-ui.label>
                        <x-ui.input id="editEmail" type="email" wire:model="editEmail" placeholder="you@example.com" class="rounded-lg border-[#DADCE0]" />
                        @error('editEmail')
                            <p class="text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <x-ui.label for="editStatus" class="text-xs font-medium text-[#5F6368]">Account status</x-ui.label>
                            <select
                                id="editStatus"
                                wire:model="editStatus"
                                @disabled($editingUserId === $currentUserId)
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20 disabled:cursor-not-allowed disabled:bg-[#F8F9FA] disabled:text-[#80868B]"
                            >
                                <option value="active">Active</option>
                                <option value="disabled">Disabled</option>
                            </select>
                            @error('editStatus')
                                <p class="text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-1.5">
                            <x-ui.label for="editRole" class="text-xs font-medium text-[#5F6368]">Role</x-ui.label>
                            <select
                                id="editRole"
                                wire:model.live="editRole"
                                @disabled($editingUserId === $currentUserId && $editRole === 'admin')
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20 disabled:cursor-not-allowed disabled:bg-[#F8F9FA] disabled:text-[#80868B]"
                            >
                                <option value="user">User (custom access)</option>
                                <option value="admin">Admin (all pages)</option>
                            </select>
                            @error('editRole')
                                <p class="text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($editingUserId === $currentUserId)
                        <p class="text-xs text-[#5F6368]">
                            You cannot disable your own account or remove your own admin role.
                        </p>
                    @endif

                    {{-- EDIT PAGE ACCESS --}}
                    @if ($editRole === 'admin')
                        <div class="flex items-start gap-2 rounded-xl bg-[#E8F0FE]/70 p-3">
                            <x-lucide-shield-check class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                            <p class="text-xs leading-relaxed text-[#3C4043]">
                                Administrators automatically have full access to all pages.
                            </p>
                        </div>
                    @else
                        <div class="space-y-2 rounded-xl border border-[#E8EAED] bg-[#F8F9FA] p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-[#202124]">Page access</span>
                                <div class="flex items-center gap-2 text-[11px] font-medium">
                                    <button type="button" wire:click="selectAllPages('edit')" class="text-[#1A73E8] hover:underline">Select all</button>
                                    <span class="text-[#DADCE0]">|</span>
                                    <button type="button" wire:click="clearAllPages('edit')" class="text-[#5F6368] hover:text-[#202124]">Clear</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($availablePages as $pageKey => $pageMeta)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-lg bg-white px-2.5 py-2 text-xs text-[#3C4043] ring-1 ring-[#E8EAED] transition hover:bg-[#E8F0FE]/40">
                                        <input
                                            type="checkbox"
                                            value="{{ $pageKey }}"
                                            wire:model="editAllowedPages"
                                            class="size-3.5 rounded border-[#DADCE0] accent-[#1A73E8]"
                                        >
                                        <span class="truncate">{{ $pageMeta['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>

                            @error('editAllowedPages')
                                <p class="text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="grid gap-1.5">
                        <x-ui.label for="newPassword" class="text-xs font-medium text-[#5F6368]">New password</x-ui.label>
                        <x-ui.input id="newPassword" type="password" wire:model="newPassword" placeholder="Leave blank to keep current password" class="rounded-lg border-[#DADCE0]" />
                        @error('newPassword')
                            <p class="text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-[#5F6368]">
                            Minimum 8 characters. Leave blank to retain the current password.
                        </p>
                    </div>

                    <div class="flex items-start gap-2 rounded-xl bg-[#E8F0FE]/70 p-3">
                        <x-lucide-info class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                        <p class="text-xs leading-relaxed text-[#3C4043]">
                            Disabled users are signed out immediately and prompted to contact their administrator when attempting to log in.
                        </p>
                    </div>

                    <x-ui.dialog-footer>
                        <button
                            type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-full bg-[#1A73E8] px-5 text-sm font-medium text-white transition hover:bg-[#1557B0]"
                        >
                            <span wire:loading.remove wire:target="updateUser">Save changes</span>
                            <span wire:loading wire:target="updateUser">Saving...</span>
                        </button>
                    </x-ui.dialog-footer>
                </form>
            </x-ui.dialog-content>
        </x-ui.dialog>

        {{-- SHARED REMOVE USER CONFIRMATION DIALOG --}}
        <x-ui.dialog id="delete-user">
            <x-ui.dialog-content class="rounded-3xl border-[#DADCE0] sm:max-w-[420px]">
                <x-ui.dialog-header>
                    <x-ui.dialog-title class="font-medium text-[#202124]">
                        Remove user account?
                    </x-ui.dialog-title>
                    <x-ui.dialog-description class="text-[#5F6368]">
                        This user will immediately lose access to AGMA One and be asked to contact their administrator if they try to sign in.
                    </x-ui.dialog-description>
                </x-ui.dialog-header>

                <div class="rounded-xl border border-[#FAD2CF] bg-[#FCE8E6]/60 p-4">
                    <p class="text-sm font-medium text-[#202124]">{{ $deletingUserName }}</p>
                    <p class="mt-0.5 text-xs text-[#5F6368]">{{ $deletingUserEmail }}</p>
                </div>

                <x-ui.dialog-footer>
                    <x-ui.dialog-close>
                        <button
                            type="button"
                            class="inline-flex h-9 items-center justify-center rounded-full border border-[#DADCE0] bg-white px-4 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                        >
                            Cancel
                        </button>
                    </x-ui.dialog-close>

                    <button
                        type="button"
                        wire:click="deleteUser"
                        class="inline-flex h-9 items-center justify-center rounded-full bg-[#D93025] px-4 text-xs font-medium text-white transition hover:bg-[#B3261E]"
                    >
                        <span wire:loading.remove wire:target="deleteUser">Remove user</span>
                        <span wire:loading wire:target="deleteUser">Removing...</span>
                    </button>
                </x-ui.dialog-footer>
            </x-ui.dialog-content>
        </x-ui.dialog>
        {{-- SHARED PASSWORD RESET REQUEST DIALOG --}}
        <x-ui.dialog id="reset-request">
            <x-ui.dialog-content class="rounded-3xl border-[#DADCE0] sm:max-w-[440px]">
                <x-ui.dialog-header>
                    <x-ui.dialog-title class="font-medium text-[#202124]">
                        Set new password
                    </x-ui.dialog-title>
                    <x-ui.dialog-description class="text-[#5F6368]">
                        Reset the password for <span class="font-medium text-[#202124]">{{ $resetRequestUserName }}</span> ({{ $resetRequestUserEmail }}).
                    </x-ui.dialog-description>
                </x-ui.dialog-header>

                <form wire:submit="fulfillResetRequest" class="space-y-4">
                    <div class="grid gap-1.5">
                        <x-ui.label for="resetNewPassword" class="text-xs font-medium text-[#5F6368]">New password</x-ui.label>
                        <x-ui.input
                            id="resetNewPassword"
                            type="password"
                            wire:model="resetNewPassword"
                            placeholder="Minimum 8 characters"
                            autocomplete="new-password"
                            class="rounded-lg border-[#DADCE0]"
                        />
                        @error('resetNewPassword')
                            <p class="text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-1.5">
                        <x-ui.label for="resetNewPassword_confirmation" class="text-xs font-medium text-[#5F6368]">Confirm new password</x-ui.label>
                        <x-ui.input
                            id="resetNewPassword_confirmation"
                            type="password"
                            wire:model="resetNewPassword_confirmation"
                            placeholder="Re-enter new password"
                            autocomplete="new-password"
                            class="rounded-lg border-[#DADCE0]"
                        />
                    </div>

                    <div class="flex items-start gap-2 rounded-xl bg-[#E8F0FE]/70 p-3">
                        <x-lucide-info class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                        <p class="text-xs leading-relaxed text-[#3C4043]">
                            Saving will sign the user out of any existing sessions and mark this request as completed.
                        </p>
                    </div>

                    <x-ui.dialog-footer>
                        <x-ui.dialog-close>
                            <button
                                type="button"
                                class="inline-flex h-9 items-center justify-center rounded-full border border-[#DADCE0] bg-white px-4 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                            >
                                Cancel
                            </button>
                        </x-ui.dialog-close>

                        <button
                            type="submit"
                            class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0]"
                        >
                            <span wire:loading.remove wire:target="fulfillResetRequest">Save password</span>
                            <span wire:loading wire:target="fulfillResetRequest">Saving...</span>
                        </button>
                    </x-ui.dialog-footer>
                </form>
            </x-ui.dialog-content>
        </x-ui.dialog>

    </div>

    {{-- SECURITY NOTE --}}
    <div class="flex items-start gap-3 rounded-2xl border border-[#D2E3FC] bg-[#E8F0FE]/60 px-5 py-4">
        <x-lucide-shield-check class="mt-0.5 size-5 shrink-0 text-[#1A73E8]" />
        <div>
            <p class="text-sm font-medium text-[#1967D2]">Account access control is enforced</p>
            <p class="mt-0.5 text-xs leading-relaxed text-[#5F6368]">
                Only active user accounts can sign in using their email address. Disabling or removing an account immediately revokes its active session.
            </p>
        </div>
    </div>

    {{-- ADD USER MODAL (COMPACT) --}}
    @if ($showCreateUserModal)
        <div
            class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto bg-[#202124]/40 px-4 py-6 backdrop-blur-[2px]"
            wire:key="create-user-modal"
            x-data
            x-on:keydown.escape.window="$wire.closeCreateUserModal()"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div
                class="my-auto w-full max-w-md overflow-hidden rounded-3xl border border-[#DADCE0] bg-white shadow-xl"
                wire:click.stop
            >
                <div class="flex items-center justify-between border-b border-[#E8EAED] px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                            <x-lucide-user-plus class="size-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-medium text-[#202124]">
                                Add user
                            </h2>
                            <p class="mt-0.5 text-xs text-[#5F6368]">
                                Create an account that can sign in with email.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="closeCreateUserModal"
                        class="flex size-9 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#F1F3F4]"
                        aria-label="Close modal"
                    >
                        <x-lucide-x class="size-5" />
                    </button>
                </div>

                <form wire:submit="saveUser">
                    <div class="max-h-[70vh] space-y-4 overflow-y-auto px-6 py-5">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                Full name <span class="text-[#D93025]">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model="name"
                                placeholder="Enter full name"
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                Email address <span class="text-[#D93025]">*</span>
                            </label>
                            <input
                                type="email"
                                wire:model="email"
                                placeholder="user@example.com"
                                autocomplete="off"
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                    Account status <span class="text-[#D93025]">*</span>
                                </label>
                                <select
                                    wire:model="status"
                                    class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                                >
                                    <option value="active">Active</option>
                                    <option value="disabled">Disabled</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                    Role <span class="text-[#D93025]">*</span>
                                </label>
                                <select
                                    wire:model.live="role"
                                    class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                                >
                                    <option value="user">User (custom access)</option>
                                    <option value="admin">Admin (all pages)</option>
                                </select>
                                @error('role')
                                    <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- PAGE ACCESS ASSIGNMENT --}}
                        @if ($role === 'admin')
                            <div class="flex items-start gap-2 rounded-xl bg-[#E8F0FE]/70 p-3">
                                <x-lucide-shield-check class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                                <p class="text-xs leading-relaxed text-[#3C4043]">
                                    Administrators automatically have full access to all pages.
                                </p>
                            </div>
                        @else
                            <div class="space-y-2 rounded-xl border border-[#E8EAED] bg-[#F8F9FA] p-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-medium text-[#202124]">
                                        Assign page access <span class="text-[#D93025]">*</span>
                                    </span>
                                    <div class="flex items-center gap-2 text-[11px] font-medium">
                                        <button type="button" wire:click="selectAllPages('create')" class="text-[#1A73E8] hover:underline">Select all</button>
                                        <span class="text-[#DADCE0]">|</span>
                                        <button type="button" wire:click="clearAllPages('create')" class="text-[#5F6368] hover:text-[#202124]">Clear</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($availablePages as $pageKey => $pageMeta)
                                        <label class="flex cursor-pointer items-center gap-2 rounded-lg bg-white px-2.5 py-2 text-xs text-[#3C4043] ring-1 ring-[#E8EAED] transition hover:bg-[#E8F0FE]/40">
                                            <input
                                                type="checkbox"
                                                value="{{ $pageKey }}"
                                                wire:model="allowedPages"
                                                class="size-3.5 rounded border-[#DADCE0] accent-[#1A73E8]"
                                            >
                                            <span class="truncate">{{ $pageMeta['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('allowedPages')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                    Password <span class="text-[#D93025]">*</span>
                                </label>
                                <input
                                    type="password"
                                    wire:model="password"
                                    placeholder="Min. 8 chars"
                                    autocomplete="new-password"
                                    class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                                >
                                @error('password')
                                    <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                                    Confirm <span class="text-[#D93025]">*</span>
                                </label>
                                <input
                                    type="password"
                                    wire:model="password_confirmation"
                                    placeholder="Re-enter"
                                    autocomplete="new-password"
                                    class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-[#E8EAED] bg-[#F8F9FA] px-6 py-4 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            wire:click="closeCreateUserModal"
                            class="inline-flex h-9 items-center justify-center rounded-full border border-[#DADCE0] bg-white px-4 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="saveUser"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="saveUser">Create user</span>
                            <span wire:loading wire:target="saveUser" class="inline-flex items-center gap-1.5">
                                <x-lucide-loader-circle class="size-3.5 animate-spin" />
                                Creating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <x-ui.sonner position="bottom-right" />

    @script
    <script>
        $wire.on('user-created', () => {
            window.toast.success('User account created successfully');
        });

        $wire.on('user-toast', (data) => {
            const payload = Array.isArray(data) ? data[0] : data;
            if (! payload?.message) {
                return;
            }

            if (payload.type === 'error') {
                window.toast.error(payload.message);
            } else {
                window.toast.success(payload.message);
            }
        });
    </script>
    @endscript

</div>

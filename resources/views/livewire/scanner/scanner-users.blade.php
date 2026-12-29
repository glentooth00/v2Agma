<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Scanner users
            </h1>
            <p class="mt-1 text-sm text-[#5F6368]">
                Manage authorized staff accounts and their assigned scanning stations.
            </p>
        </div>

        <button
            type="button"
            wire:click="openScannerUserModal"
            class="inline-flex h-10 w-fit items-center justify-center gap-2 rounded-full bg-[#1A73E8] px-5 text-sm font-medium text-white transition hover:bg-[#1557B0] hover:shadow-sm"
        >
            <x-lucide-user-plus class="size-4" />
            Add scanner user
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
            <p class="mt-0.5 text-sm text-[#5F6368]">Total scanner users</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                    <x-lucide-user-check class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Available</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($activeUsers) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Active accounts</p>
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
            <p class="mt-0.5 text-sm text-[#5F6368]">Disabled accounts</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#F3E8FD] text-[#7627BB]">
                    <x-lucide-scan-line class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Stations</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($totalStations) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Assigned stations</p>
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

        {{-- TABLE HEADER --}}
        <div class="flex flex-col justify-between gap-4 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    Authorized accounts
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Staff accounts permitted to access the AGMA One Scanner app.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative">
                    <x-lucide-search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                    <input
                        type="search"
                        placeholder="Search scanner users..."
                        class="h-10 w-full rounded-full border border-[#DADCE0] bg-[#F8F9FA] pl-9 pr-4 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:bg-white focus:ring-2 focus:ring-[#1A73E8]/20 sm:w-64"
                    />
                </div>

                <select class="h-10 rounded-full border border-[#DADCE0] bg-white px-4 text-sm text-[#3C4043] outline-none focus:border-[#1A73E8]">
                    <option>All status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="px-6 py-3">Staff member</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Assigned station</th>
                        <th class="px-6 py-3">Last activity</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse ($scannerUsers as $user)
                        @php
                            $fullName = trim(
                                $user->firstname . ' ' .
                                ($user->middlename ? $user->middlename . ' ' : '') .
                                $user->lastname
                            );

                            $initials = strtoupper(
                                substr($user->firstname, 0, 1) .
                                substr($user->lastname, 0, 1)
                            );
                        @endphp

                        <tr wire:key="scanner-user-{{ $user->id }}" class="transition hover:bg-[#F8F9FA]">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-xs font-medium text-[#1967D2]">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#202124]">{{ $fullName }}</p>
                                        <p class="text-xs text-[#5F6368]">Scanner staff</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-3.5 text-[#5F6368]">
                                {{ $user->username }}
                            </td>

                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F0FE] px-2.5 py-1 text-xs font-medium text-[#1967D2]">
                                    <x-lucide-scan-line class="size-3.5" />
                                    {{ $user->assigned_station }}
                                </span>
                            </td>

                            <td class="px-6 py-3.5 text-[#80868B]">—</td>

                            <td class="px-6 py-3.5">
                                @if ($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-2.5 py-1 text-[11px] font-medium text-[#137333]">
                                        <span class="size-1.5 rounded-full bg-[#1E8E3E]"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F1F3F4] px-2.5 py-1 text-[11px] font-medium text-[#5F6368]">
                                        <span class="size-1.5 rounded-full bg-[#80868B]"></span>
                                        Disabled
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-3.5 text-right">
                                <button
                                    type="button"
                                    title="Manage scanner user"
                                    wire:click="editScannerUser({{ $user->id }})"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]"
                                >
                                    <x-lucide-ellipsis class="size-4" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                    <x-lucide-users class="size-5" />
                                </div>
                                <p class="mt-3 text-sm font-medium text-[#202124]">
                                    No scanner users found
                                </p>
                                <p class="mt-1 text-xs text-[#5F6368]">
                                    Add a scanner user to get started.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#E8EAED] px-6 py-3.5">
            <p class="text-xs text-[#5F6368]">
                Showing <span class="font-medium text-[#202124]">{{ $scannerUsers->count() }}</span>
                of <span class="font-medium text-[#202124]">{{ number_format($totalUsers) }}</span> scanner users
            </p>
        </div>

        {{-- SHARED EDIT SCANNER USER DIALOG --}}
        <x-ui.dialog id="edit-scanner-user">
            <x-ui.dialog-content class="rounded-3xl border-[#DADCE0] sm:max-w-[500px]">
                <x-ui.dialog-header>
                    <x-ui.dialog-title class="font-medium text-[#202124]">
                        Manage scanner user
                    </x-ui.dialog-title>
                    <x-ui.dialog-description class="text-[#5F6368]">
                        Update staff information, login credentials, station assignment, and account access.
                    </x-ui.dialog-description>
                </x-ui.dialog-header>

                <form wire:submit="updateScannerUser" class="space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center gap-2 text-[#1A73E8]">
                            <x-lucide-user-round class="size-4" />
                            <h3 class="text-xs font-medium uppercase tracking-wider">Personal information</h3>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="grid gap-1.5">
                                <x-ui.label for="editFirstname" class="text-xs font-medium text-[#5F6368]">First name</x-ui.label>
                                <x-ui.input id="editFirstname" wire:model="editFirstname" placeholder="First name" class="rounded-lg border-[#DADCE0]" />
                                @error('editFirstname')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-1.5">
                                <x-ui.label for="editMiddlename" class="text-xs font-medium text-[#5F6368]">Middle name</x-ui.label>
                                <x-ui.input id="editMiddlename" wire:model="editMiddlename" placeholder="Optional" class="rounded-lg border-[#DADCE0]" />
                                @error('editMiddlename')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-1.5 sm:col-span-2">
                                <x-ui.label for="editLastname" class="text-xs font-medium text-[#5F6368]">Last name</x-ui.label>
                                <x-ui.input id="editLastname" wire:model="editLastname" placeholder="Last name" class="rounded-lg border-[#DADCE0]" />
                                @error('editLastname')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-[#E8EAED]"></div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-2 text-[#1A73E8]">
                            <x-lucide-shield-check class="size-4" />
                            <h3 class="text-xs font-medium uppercase tracking-wider">Login credentials</h3>
                        </div>

                        <div class="grid gap-1.5">
                            <x-ui.label for="editUsername" class="text-xs font-medium text-[#5F6368]">Username</x-ui.label>
                            <x-ui.input id="editUsername" wire:model="editUsername" placeholder="Enter username" class="rounded-lg border-[#DADCE0]" />
                            @error('editUsername')
                                <p class="text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-1.5">
                            <x-ui.label for="newPassword" class="text-xs font-medium text-[#5F6368]">New password</x-ui.label>
                            <x-ui.input id="newPassword" type="password" wire:model="newPassword" placeholder="Enter new password" class="rounded-lg border-[#DADCE0]" />
                            @error('newPassword')
                                <p class="text-xs text-[#D93025]">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-[#5F6368]">Leave blank to retain the current password. Minimum 8 characters.</p>
                        </div>
                    </div>

                    <div class="border-t border-[#E8EAED]"></div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-2 text-[#1A73E8]">
                            <x-lucide-settings class="size-4" />
                            <h3 class="text-xs font-medium uppercase tracking-wider">Scanner assignment</h3>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="grid gap-1.5">
                                <x-ui.label for="editAssignedStation" class="text-xs font-medium text-[#5F6368]">Assigned station</x-ui.label>
                                <x-ui.input id="editAssignedStation" wire:model="editAssignedStation" placeholder="e.g. STATION-01" class="rounded-lg border-[#DADCE0]" />
                                @error('editAssignedStation')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-1.5">
                                <x-ui.label for="editStatus" class="text-xs font-medium text-[#5F6368]">Account status</x-ui.label>
                                <select
                                    id="editStatus"
                                    wire:model="editStatus"
                                    class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                                >
                                    <option value="active">Active</option>
                                    <option value="disabled">Disabled</option>
                                </select>
                                @error('editStatus')
                                    <p class="text-xs text-[#D93025]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-start gap-2 rounded-xl bg-[#E8F0FE]/70 p-3">
                            <x-lucide-info class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                            <p class="text-xs leading-relaxed text-[#3C4043]">
                                Disabled accounts will not be allowed to authenticate in the scanner application.
                            </p>
                        </div>
                    </div>

                    <x-ui.dialog-footer>
                        <button
                            type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-full bg-[#1A73E8] px-5 text-sm font-medium text-white transition hover:bg-[#1557B0]"
                        >
                            <span wire:loading.remove wire:target="updateScannerUser">Save changes</span>
                            <span wire:loading wire:target="updateScannerUser">Saving...</span>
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
            <p class="text-sm font-medium text-[#1967D2]">Scanner access is restricted</p>
            <p class="mt-0.5 text-xs leading-relaxed text-[#5F6368]">
                Only administrator-authorized accounts can sign in to the AGMA One Scanner app. Deactivating an account revokes its active API tokens.
            </p>
        </div>
    </div>

    {{-- ADD SCANNER USER MODAL --}}
    @if ($showScannerUserModal)
        <div
            class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto bg-[#202124]/40 px-4 py-6 backdrop-blur-[2px]"
            wire:key="scanner-user-modal"
            x-data
            x-on:keydown.escape.window="$wire.closeScannerUserModal()"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div
                class="my-auto w-full max-w-xl overflow-hidden rounded-3xl border border-[#DADCE0] bg-white shadow-xl"
                wire:click.stop
            >
                <div class="flex items-center justify-between border-b border-[#E8EAED] px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                            <x-lucide-user-plus class="size-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-medium text-[#202124]">Add scanner user</h2>
                            <p class="mt-0.5 text-xs text-[#5F6368]">Create an authorized scanner account.</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="closeScannerUserModal"
                        class="flex size-9 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#F1F3F4]"
                        aria-label="Close modal"
                    >
                        <x-lucide-x class="size-5" />
                    </button>
                </div>

                <form wire:submit="saveScannerUser">
                    <div class="max-h-[70vh] space-y-5 overflow-y-auto px-6 py-5">
                        <div>
                            <h3 class="text-xs font-medium uppercase tracking-wider text-[#1A73E8]">Personal information</h3>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">First name <span class="text-[#D93025]">*</span></label>
                                    <input type="text" wire:model="firstname" placeholder="First name" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                    @error('firstname')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Middle name</label>
                                    <input type="text" wire:model="middlename" placeholder="Optional" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                    @error('middlename')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Last name <span class="text-[#D93025]">*</span></label>
                                    <input type="text" wire:model="lastname" placeholder="Last name" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                    @error('lastname')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-[#E8EAED] pt-4">
                            <h3 class="text-xs font-medium uppercase tracking-wider text-[#1A73E8]">Account configuration</h3>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Account status <span class="text-[#D93025]">*</span></label>
                                    <select wire:model="status" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                        <option value="active">Active</option>
                                        <option value="disabled">Disabled</option>
                                    </select>
                                    @error('status')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Assigned station <span class="text-[#D93025]">*</span></label>
                                    <select wire:model="assignedStation" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                        <option value="">Select station</option>
                                        @foreach (range(1, 7) as $station)
                                            <option value="STATION-{{ str_pad($station, 2, '0', STR_PAD_LEFT) }}">
                                                STATION-{{ str_pad($station, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('assignedStation')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-[#E8EAED] pt-4">
                            <h3 class="text-xs font-medium uppercase tracking-wider text-[#1A73E8]">Login credentials</h3>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Username <span class="text-[#D93025]">*</span></label>
                                    <input type="text" wire:model="username" placeholder="Enter username" autocomplete="off" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                    @error('username')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-[#5F6368]">Password <span class="text-[#D93025]">*</span></label>
                                    <input type="password" wire:model="password" placeholder="Min. 8 characters" autocomplete="new-password" class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3 text-sm text-[#202124] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20">
                                    @error('password')<p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-[#E8EAED] bg-[#F8F9FA] px-6 py-4 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            wire:click="closeScannerUserModal"
                            class="inline-flex h-9 items-center justify-center rounded-full border border-[#DADCE0] bg-white px-4 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="saveScannerUser"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="saveScannerUser">Create scanner user</span>
                            <span wire:loading wire:target="saveScannerUser" class="inline-flex items-center gap-1.5">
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
        $wire.on('scanner-user-created', () => {
            window.toast.success('Scanner user created successfully');
        });

        $wire.on('scanner-user-updated', () => {
            window.toast.success('Scanner user updated successfully');
        });
    </script>
    @endscript

</div>

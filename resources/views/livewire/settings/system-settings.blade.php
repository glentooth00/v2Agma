<div class="mx-auto max-w-[960px] space-y-6">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
            System settings
        </h1>
        <p class="mt-1 text-sm text-[#5F6368]">
            Manage your account profile, login email, and password.
        </p>
    </div>

    {{-- PROFILE INFORMATION --}}
    <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                <x-lucide-user-round class="size-5" />
            </div>
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    Profile information
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Update your display name and the email address you use to sign in.
                </p>
            </div>
        </div>

        <form wire:submit="updateProfile">
            <div class="space-y-4 p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="settings_name" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Full name <span class="text-[#D93025]">*</span>
                        </label>
                        <input
                            type="text"
                            id="settings_name"
                            wire:model="name"
                            placeholder="Enter your full name"
                            class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="settings_email" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Email address <span class="text-[#D93025]">*</span>
                        </label>
                        <input
                            type="email"
                            id="settings_email"
                            wire:model="email"
                            placeholder="you@example.com"
                            class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t border-[#E8EAED] bg-[#F8F9FA] px-6 py-4">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="updateProfile"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="updateProfile">Save profile</span>
                    <span wire:loading wire:target="updateProfile" class="inline-flex items-center gap-1.5">
                        <x-lucide-loader-circle class="size-3.5 animate-spin" />
                        Saving...
                    </span>
                </button>
            </div>
        </form>
    </section>

    {{-- CHANGE PASSWORD --}}
    <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                <x-lucide-key-round class="size-5" />
            </div>
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    Change password
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Use a strong password with at least 8 characters to keep your account secure.
                </p>
            </div>
        </div>

        <form wire:submit="updatePassword">
            <div class="space-y-4 p-6">
                <div class="max-w-md">
                    <label for="current_password" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                        Current password <span class="text-[#D93025]">*</span>
                    </label>
                    <input
                        type="password"
                        id="current_password"
                        wire:model="current_password"
                        placeholder="Enter current password"
                        autocomplete="current-password"
                        class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                    >
                    @error('current_password')
                        <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_password" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            New password <span class="text-[#D93025]">*</span>
                        </label>
                        <input
                            type="password"
                            id="new_password"
                            wire:model="password"
                            placeholder="Minimum 8 characters"
                            autocomplete="new-password"
                            class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-[#D93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Confirm new password <span class="text-[#D93025]">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            wire:model="password_confirmation"
                            placeholder="Re-enter new password"
                            autocomplete="new-password"
                            class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white px-3.5 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                        >
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t border-[#E8EAED] bg-[#F8F9FA] px-6 py-4">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="updatePassword"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="updatePassword">Update password</span>
                    <span wire:loading wire:target="updatePassword" class="inline-flex items-center gap-1.5">
                        <x-lucide-loader-circle class="size-3.5 animate-spin" />
                        Updating...
                    </span>
                </button>
            </div>
        </form>
    </section>

    <x-ui.sonner position="bottom-right" />

    @script
    <script>
        $wire.on('settings-toast', (data) => {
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

<x-layout.login title="Request password reset">

<div class="flex min-h-screen flex-col items-center justify-center bg-[#F0F4F9] px-4 py-10 sm:px-6">

    <div class="w-full max-w-[860px] rounded-[28px] bg-white p-8 shadow-sm sm:p-10 lg:grid lg:grid-cols-[1fr_1.05fr] lg:gap-12 lg:p-12">

        {{-- LEFT: BRAND & HEADING --}}
        <div class="flex flex-col justify-between">
            <div>
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#E8F0FE]">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                            <rect x="3" y="3" width="8" height="8" rx="2.5" fill="#4285F4"/>
                            <rect x="13" y="3" width="8" height="8" rx="2.5" fill="#34A853"/>
                            <rect x="3" y="13" width="8" height="8" rx="2.5" fill="#FBBC04"/>
                            <rect x="13" y="13" width="8" height="8" rx="2.5" fill="#EA4335"/>
                        </svg>
                    </div>
                    <span class="font-display text-xl font-semibold tracking-tight text-[#202124]">
                        AGMA <span class="font-normal text-[#5F6368]">One</span>
                    </span>
                </div>

                <h1 class="text-3xl font-normal tracking-tight text-[#202124]">
                    Forgot password?
                </h1>

                <p class="mt-3 text-[15px] leading-6 text-[#5F6368]">
                    Submit a password change request and an administrator will set a new password for your account.
                </p>
            </div>

            <div class="mt-10 hidden items-start gap-3 rounded-2xl bg-[#F8F9FA] p-4 lg:flex">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                    <x-lucide-shield-check class="h-4 w-4" />
                </div>
                <div>
                    <p class="text-xs font-medium text-[#202124]">Administrator-verified reset</p>
                    <p class="mt-0.5 text-xs leading-5 text-[#5F6368]">
                        Requests appear immediately in the Manage Users console for authorized administrators.
                    </p>
                </div>
            </div>
        </div>

        {{-- RIGHT: FORM --}}
        <div class="mt-8 flex flex-col justify-center lg:mt-0">

            @if (session('account_error'))
                <div
                    role="alert"
                    class="mb-5 flex items-start gap-3 rounded-2xl border border-[#F6E3A6] bg-[#FEF7E0] px-4 py-3.5 text-sm text-[#B06000]"
                >
                    <x-lucide-triangle-alert class="mt-0.5 h-5 w-5 shrink-0 text-[#B06000]" />
                    <div>
                        <p class="font-medium text-[#202124]">Access restricted</p>
                        <p class="mt-0.5 text-xs leading-5 text-[#5F6368]">
                            {{ session('account_error') }}
                        </p>
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-[#CEEAD6] bg-[#E6F4EA] px-4 py-3.5 text-sm text-[#137333]">
                    <x-lucide-circle-check class="mt-0.5 h-4 w-4 shrink-0" />
                    <span class="text-xs leading-5">{{ session('status') }}</span>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('password.request.store') }}"
                class="space-y-5"
                x-data="{ submitting: false }"
                @submit="submitting = true"
            >
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                        Account email address
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        autocomplete="username"
                        required
                        autofocus
                        class="h-12 w-full rounded-lg border border-[#DADCE0] bg-white px-4 text-[15px] text-[#202124] outline-none transition placeholder:text-[#80868B] hover:border-[#202124]/40 focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                    >
                    @error('email')
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#D93025]">
                            <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="reason" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                        Note for administrator <span class="text-[#80868B]">(optional)</span>
                    </label>
                    <textarea
                        name="reason"
                        id="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Optional message (e.g. forgot my password after device change)"
                        class="w-full rounded-lg border border-[#DADCE0] bg-white px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] hover:border-[#202124]/40 focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                    >{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-1.5 text-xs text-[#D93025]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex h-10 items-center justify-center rounded-full px-4 text-sm font-medium text-[#1A73E8] transition hover:bg-[#E8F0FE]"
                    >
                        Back to sign in
                    </a>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-[#1A73E8] px-6 text-sm font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span x-show="!submitting">Send request</span>
                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                            <x-lucide-loader-circle class="h-4 w-4 animate-spin" />
                            Sending...
                        </span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <div class="mt-5 flex w-full max-w-[860px] flex-col items-center justify-between gap-2 px-2 text-xs text-[#5F6368] sm:flex-row">
        <p>© {{ date('Y') }} AGMA One</p>
        <p>Assembly &amp; Member Management Console</p>
    </div>

</div>

</x-layout.login>

<x-layout.login title="Access Denied">

<div class="flex min-h-screen items-center justify-center bg-[#F0F4F9] px-4 py-10">
    <div class="w-full max-w-md rounded-[28px] bg-white p-8 text-center shadow-sm sm:p-10">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FCE8E6] text-[#D93025]">
            <x-lucide-shield-alert class="h-7 w-7" />
        </div>

        <p class="mt-5 text-xs font-medium uppercase tracking-wider text-[#5F6368]">
            Error 403
        </p>

        <h1 class="mt-2 text-2xl font-medium tracking-tight text-[#202124]">
            Access denied
        </h1>

        <p class="mt-3 text-sm leading-6 text-[#5F6368]">
            {{ $exception->getMessage() ?: 'You do not have permission to view this page. Please contact your administrator.' }}
        </p>

        @php
            $backRoute = auth()->check() ? auth()->user()->firstAccessibleRoute() : 'login';
        @endphp

        <div class="mt-7 flex flex-col justify-center gap-2 sm:flex-row">
            @if ($backRoute)
                <a
                    href="{{ route($backRoute) }}"
                    class="inline-flex h-10 items-center justify-center rounded-full bg-[#1A73E8] px-6 text-sm font-medium text-white transition hover:bg-[#1557B0]"
                >
                    Go to allowed page
                </a>
            @endif

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex h-10 w-full items-center justify-center rounded-full border border-[#DADCE0] bg-white px-6 text-sm font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                    >
                        Sign out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</div>

</x-layout.login>

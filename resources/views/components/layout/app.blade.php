<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'AGMA ONE' }} · AGMA ONE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F8F9FA] text-[#202124] antialiased">

    <x-ui.sidebar-provider :default-open="true" persist="agma_sidebar">

        {{-- SIDEBAR --}}
        <x-ui.sidebar collapsible="icon" class="border-r border-[#E0E2E7] bg-white">

            {{-- SIDEBAR HEADER --}}
            <x-ui.sidebar-header class="h-16 justify-center border-b border-[#E0E2E7] px-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E8F0FE]">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                            <rect x="3" y="3" width="8" height="8" rx="2.5" fill="#4285F4"/>
                            <rect x="13" y="3" width="8" height="8" rx="2.5" fill="#34A853"/>
                            <rect x="3" y="13" width="8" height="8" rx="2.5" fill="#FBBC04"/>
                            <rect x="13" y="13" width="8" height="8" rx="2.5" fill="#EA4335"/>
                        </svg>
                    </div>

                    <div class="min-w-0 group-data-[collapsible=icon]:hidden">
                        <p class="font-display text-[17px] font-semibold leading-tight tracking-tight text-[#202124]">
                            AGMA <span class="font-normal text-[#5F6368]">One</span>
                        </p>
                        <p class="text-[11px] font-medium text-[#5F6368]">
                            Admin Console
                        </p>
                    </div>
                </a>
            </x-ui.sidebar-header>

            {{-- SIDEBAR CONTENT --}}
            @php
                $navUser = auth()->user();
                $canDashboard = $navUser?->hasPageAccess('dashboard') ?? false;
                $canMembers = $navUser?->hasPageAccess('members') ?? false;
                $canAgmEvents = $navUser?->hasPageAccess('agm_events') ?? false;
                $canRegistrations = $navUser?->hasPageAccess('registrations') ?? false;
                $canAttendance = $navUser?->hasPageAccess('attendance') ?? false;
                $hasMainMenu = $canDashboard || $canMembers || $canAgmEvents || $canRegistrations || $canAttendance;

                $canReports = $navUser?->hasPageAccess('reports') ?? false;
                $canManageUsers = $navUser?->hasPageAccess('manage_users') ?? false;
                $canScannerUsers = $navUser?->hasPageAccess('scanner_users') ?? false;
                $canSystemSettings = $navUser?->hasPageAccess('system_settings') ?? false;
                $hasManagementMenu = $canReports || $canManageUsers || $canScannerUsers || $canSystemSettings;
            @endphp

            <x-ui.sidebar-content class="px-3 py-4">

                @if ($hasMainMenu)
                    <x-ui.sidebar-group>
                        <x-ui.sidebar-group-label class="px-3 text-[11px] font-medium uppercase tracking-[0.06em] text-[#5F6368]">
                            Main Menu
                        </x-ui.sidebar-group-label>

                        <x-ui.sidebar-group-content>
                            <x-ui.sidebar-menu class="space-y-0.5">

                                @if ($canDashboard)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('dashboard') }}"
                                            :is-active="request()->routeIs('dashboard')"
                                            tooltip="Dashboard">
                                            <x-lucide-layout-dashboard class="h-4 w-4" />
                                            <span>Dashboard</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canMembers)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('members.index') }}"
                                            :is-active="request()->routeIs('members.*')"
                                            tooltip="Members">
                                            <x-lucide-users class="h-4 w-4" />
                                            <span>Members</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canAgmEvents)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button as="a" href="#" tooltip="AGM Events">
                                            <x-lucide-calendar-days class="h-4 w-4" />
                                            <span>AGM Events</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canRegistrations)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('registrations.index') }}"
                                            :is-active="request()->routeIs('registrations.*')"
                                            tooltip="Registrations">
                                            <x-lucide-clipboard class="h-4 w-4" />
                                            <span>Registrations</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canAttendance)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button as="a" href="#" tooltip="Attendance">
                                            <x-lucide-user-check class="h-4 w-4" />
                                            <span>Attendance</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                            </x-ui.sidebar-menu>
                        </x-ui.sidebar-group-content>
                    </x-ui.sidebar-group>
                @endif

                @if ($hasMainMenu && $hasManagementMenu)
                    <x-ui.sidebar-separator class="my-3 bg-[#E0E2E7]" />
                @endif

                @if ($hasManagementMenu)
                    <x-ui.sidebar-group>
                        <x-ui.sidebar-group-label class="px-3 text-[11px] font-medium uppercase tracking-[0.06em] text-[#5F6368]">
                            Management
                        </x-ui.sidebar-group-label>

                        <x-ui.sidebar-group-content>
                            <x-ui.sidebar-menu class="space-y-0.5">

                                @if ($canReports)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button as="a" href="#" tooltip="Reports">
                                            <x-lucide-chart-no-axes-combined class="h-4 w-4" />
                                            <span>Reports</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canManageUsers)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('users.index') }}"
                                            :is-active="request()->routeIs('users.index')"
                                            tooltip="Manage Users">
                                            <x-lucide-user-cog class="h-4 w-4" />
                                            <span>Manage Users</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canScannerUsers)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('scanner-users.index') }}"
                                            :is-active="request()->routeIs('scanner-users.index')"
                                            tooltip="Scanner Users">
                                            <x-lucide-scan-line class="h-4 w-4" />
                                            <span>Scanner Users</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                                @if ($canSystemSettings)
                                    <x-ui.sidebar-menu-item>
                                        <x-ui.sidebar-menu-button
                                            as="a"
                                            href="{{ route('settings.index') }}"
                                            :is-active="request()->routeIs('settings.*')"
                                            tooltip="System Settings">
                                            <x-lucide-settings class="h-4 w-4" />
                                            <span>System Settings</span>
                                        </x-ui.sidebar-menu-button>
                                    </x-ui.sidebar-menu-item>
                                @endif

                            </x-ui.sidebar-menu>
                        </x-ui.sidebar-group-content>
                    </x-ui.sidebar-group>
                @endif

            </x-ui.sidebar-content>

            {{-- SIDEBAR FOOTER --}}
            <x-ui.sidebar-footer class="border-t border-[#E0E2E7] p-3">

                <div class="flex items-center gap-3 rounded-full p-1.5 group-data-[collapsible=icon]:justify-center">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A73E8] text-sm font-medium text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1 group-data-[collapsible=icon]:hidden">
                        <p class="truncate text-sm font-medium text-[#202124]">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p class="truncate text-xs text-[#5F6368]">
                            {{ auth()->user()->email ?? '' }}
                        </p>
                    </div>

                </div>

            </x-ui.sidebar-footer>

        </x-ui.sidebar>

        {{-- MAIN CONTENT --}}
        <x-ui.sidebar-inset class="bg-[#F8F9FA]">

            {{-- TOP HEADER --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E0E2E7] bg-white px-4 sm:px-6">

                <div class="flex items-center gap-3">
                    <x-ui.sidebar-trigger class="rounded-full text-[#5F6368] hover:bg-[#F1F3F4] hover:text-[#202124]" />

                    <div>
                        <h1 class="text-[18px] font-medium tracking-tight text-[#202124]">
                            {{ $title ?? 'Dashboard' }}
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-medium text-[#202124]">
                            {{ now()->format('l') }}
                        </p>
                        <p class="text-[11px] text-[#5F6368]">
                            {{ now()->format('F d, Y') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="flex items-center border-l border-[#E0E2E7] pl-3">
                        @csrf
                        <button
                            type="submit"
                            title="Sign out"
                            aria-label="Sign out"
                            class="flex h-10 w-10 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#D93025] focus:outline-none focus:ring-2 focus:ring-[#1A73E8]/30"
                        >
                            <x-lucide-log-out class="h-[18px] w-[18px]" />
                        </button>
                    </form>
                </div>

            </header>

            {{-- PAGE CONTENT --}}
            <main class="min-h-[calc(100vh-4rem)] bg-[#F8F9FA] p-4 sm:p-6 lg:p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>

        </x-ui.sidebar-inset>

    </x-ui.sidebar-provider>

    @livewireScripts

</body>
</html>

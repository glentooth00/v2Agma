<x-layout.app title="Dashboard">

    <div class="mx-auto max-w-[1440px] space-y-6">

        {{-- PAGE HEADING --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[22px] font-medium tracking-tight text-[#202124]">
                    Welcome back, {{ auth()->user()->name ?? 'Administrator' }}
                </h2>
                <p class="mt-1 text-sm text-[#5F6368]">
                    Monitor member records, registrations, and assembly attendance in one place.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-[#CEEAD6] bg-[#E6F4EA] px-3.5 py-1.5">
                <span class="h-2 w-2 rounded-full bg-[#1E8E3E]"></span>
                <span class="text-xs font-medium text-[#137333]">
                    System operational
                </span>
            </div>
        </div>

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL MEMBERS --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-5 transition hover:border-[#C2C7CC] hover:shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex size-10 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                        <x-lucide-users class="size-5" />
                    </div>
                    <span class="text-xs font-medium text-[#5F6368]">Directory</span>
                </div>
                <p class="mt-5 text-[28px] font-medium leading-tight tracking-tight text-[#202124] tabular-nums">
                    {{ number_format($totalMembers ?? 0) }}
                </p>
                <p class="mt-1 text-sm text-[#5F6368]">Total members</p>
            </div>

            {{-- ONLINE REGISTRATIONS --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-5 transition hover:border-[#C2C7CC] hover:shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex size-10 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                        <x-lucide-clipboard-list class="size-5" />
                    </div>
                    <span class="text-xs font-medium text-[#5F6368]">Online</span>
                </div>
                <p class="mt-5 text-[28px] font-medium leading-tight tracking-tight text-[#202124] tabular-nums">
                    {{ number_format($totalRegistrations ?? 0) }}
                </p>
                <p class="mt-1 text-sm text-[#5F6368]">AGMA registrations</p>
            </div>

            {{-- MEMBERS PRESENT --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-5 transition hover:border-[#C2C7CC] hover:shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex size-10 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                        <x-lucide-user-check class="size-5" />
                    </div>
                    <span class="text-xs font-medium text-[#5F6368]">Check-ins</span>
                </div>
                <p class="mt-5 text-[28px] font-medium leading-tight tracking-tight text-[#202124] tabular-nums">
                    {{ number_format($totalPresent ?? 0) }}
                </p>
                <p class="mt-1 text-sm text-[#5F6368]">Members present</p>
            </div>

            {{-- INACTIVE MEMBERS --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-5 transition hover:border-[#C2C7CC] hover:shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex size-10 items-center justify-center rounded-full bg-[#FCE8E6] text-[#D93025]">
                        <x-lucide-user-round-x class="size-5" />
                    </div>
                    <span class="text-xs font-medium text-[#5F6368]">Records</span>
                </div>
                <p class="mt-5 text-[28px] font-medium leading-tight tracking-tight text-[#202124] tabular-nums">
                    {{ number_format($inactiveMembers ?? 0) }}
                </p>
                <p class="mt-1 text-sm text-[#5F6368]">Inactive members</p>
            </div>

        </div>

        {{-- MAIN DASHBOARD CONTENT --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- ASSEMBLY OVERVIEW --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-6 xl:col-span-2">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-base font-medium text-[#202124]">
                            Assembly overview
                        </h3>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            Attendance summary for the current assembly
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-[#E8F0FE] px-3 py-1 text-xs font-medium text-[#1967D2]">
                        Current AGM
                    </span>
                </div>

                @php
                    $membersCount = $totalMembers ?? 0;
                    $present = $totalPresent ?? 0;
                    $attendanceRate = $membersCount > 0
                        ? min(100, round(($present / $membersCount) * 100, 2))
                        : 0;
                    $notPresent = max(0, $membersCount - $present);
                @endphp

                {{-- ATTENDANCE RATE --}}
                <div class="mt-8">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-[#5F6368]">
                                Attendance rate
                            </p>
                            <h2 class="mt-1 text-4xl font-medium tracking-tight text-[#202124] tabular-nums">
                                {{ number_format($attendanceRate, 2) }}<span class="text-xl text-[#5F6368]">%</span>
                            </h2>
                        </div>

                        <p class="text-xs text-[#5F6368]">
                            {{ number_format($present) }} of {{ number_format($membersCount) }} total members
                        </p>
                    </div>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-[#E8EAED]">
                        <div
                            class="h-full rounded-full bg-[#1A73E8] transition-all duration-500"
                            style="width: {{ $attendanceRate }}%"
                        ></div>
                    </div>
                </div>

                {{-- ATTENDANCE BREAKDOWN --}}
                <div class="mt-8 grid grid-cols-1 gap-4 border-t border-[#E8EAED] pt-6 sm:grid-cols-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#1E8E3E]"></span>
                            <p class="text-xs font-medium text-[#5F6368]">Present</p>
                        </div>
                        <p class="mt-2 text-2xl font-medium text-[#202124] tabular-nums">
                            {{ number_format($present) }}
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#F9AB00]"></span>
                            <p class="text-xs font-medium text-[#5F6368]">Not yet present</p>
                        </div>
                        <p class="mt-2 text-2xl font-medium text-[#202124] tabular-nums">
                            {{ number_format($notPresent) }}
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#1A73E8]"></span>
                            <p class="text-xs font-medium text-[#5F6368]">Total members</p>
                        </div>
                        <p class="mt-2 text-2xl font-medium text-[#202124] tabular-nums">
                            {{ number_format($membersCount) }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- QUICK ACTIONS --}}
            <div class="rounded-2xl border border-[#DADCE0] bg-white p-6">

                <div>
                    <h3 class="text-base font-medium text-[#202124]">
                        Quick actions
                    </h3>
                    <p class="mt-0.5 text-xs text-[#5F6368]">
                        Common administrative tasks
                    </p>
                </div>

                <div class="mt-5 space-y-2">
                    @php
                        $dashUser = auth()->user();
                        $dashCanMembers = $dashUser?->hasPageAccess('members') ?? false;
                        $dashCanUsers = $dashUser?->hasPageAccess('manage_users') ?? false;
                        $dashCanScanner = $dashUser?->hasPageAccess('scanner_users') ?? false;
                    @endphp

                    @if ($dashCanMembers)
                        <a href="{{ route('members.index') }}"
                            class="group flex items-center gap-3 rounded-xl border border-[#E8EAED] p-3 transition hover:bg-[#F8F9FA]">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                                <x-lucide-users class="h-5 w-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-[#202124]">Manage members</p>
                                <p class="text-xs text-[#5F6368]">Browse member-consumer records</p>
                            </div>
                            <x-lucide-chevron-right class="h-4 w-4 text-[#5F6368] transition group-hover:translate-x-0.5" />
                        </a>
                    @endif

                    @if ($dashCanUsers)
                        <a href="{{ route('users.index') }}"
                            class="group flex items-center gap-3 rounded-xl border border-[#E8EAED] p-3 transition hover:bg-[#F8F9FA]">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                                <x-lucide-user-cog class="h-5 w-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-[#202124]">Manage users</p>
                                <p class="text-xs text-[#5F6368]">Control admin sign-in access</p>
                            </div>
                            <x-lucide-chevron-right class="h-4 w-4 text-[#5F6368] transition group-hover:translate-x-0.5" />
                        </a>
                    @endif

                    @if ($dashCanScanner)
                        <a href="{{ route('scanner-users.index') }}"
                            class="group flex items-center gap-3 rounded-xl border border-[#E8EAED] p-3 transition hover:bg-[#F8F9FA]">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                                <x-lucide-scan-line class="h-5 w-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-[#202124]">Scanner accounts</p>
                                <p class="text-xs text-[#5F6368]">Assign check-in stations</p>
                            </div>
                            <x-lucide-chevron-right class="h-4 w-4 text-[#5F6368] transition group-hover:translate-x-0.5" />
                        </a>
                    @endif

                    @if (! $dashCanMembers && ! $dashCanUsers && ! $dashCanScanner)
                        <p class="py-4 text-center text-xs text-[#5F6368]">
                            No quick actions available for your role.
                        </p>
                    @endif

                </div>
            </div>

        </div>

        {{-- RECENT REGISTRATIONS --}}
        <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

            <div class="flex flex-col justify-between gap-2 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-medium text-[#202124]">
                        Recent registrations
                    </h3>
                    <p class="mt-0.5 text-xs text-[#5F6368]">
                        Latest member-consumer registrations
                    </p>
                </div>

                @if (auth()->user()?->hasPageAccess('registrations'))
                    <a href="{{ route('registrations.index') }}" class="text-xs font-medium text-[#1A73E8] hover:underline">
                        View all
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                        <tr>
                            <th class="px-6 py-3">Member / Consumer</th>
                            <th class="px-6 py-3">Account number</th>
                            <th class="px-6 py-3">Classification</th>
                            <th class="px-6 py-3">Registration date</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E8EAED]">
                        @forelse(($recentRegistrations ?? []) as $registration)
                            <tr class="transition hover:bg-[#F8F9FA]">
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-[#202124]">
                                    {{ $registration->name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#5F6368] tabular-nums">
                                    {{ $registration->account_number }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-[#E8F0FE] px-2.5 py-1 text-xs font-medium text-[#1967D2]">
                                        {{ str($registration->classification)->replace('_', ' ')->title() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#5F6368]">
                                    {{ $registration->created_at?->format('M d, Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-2.5 py-1 text-xs font-medium text-[#137333]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#1E8E3E]"></span>
                                        Registered
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                        <x-lucide-inbox class="h-6 w-6" />
                                    </div>
                                    <p class="mt-3 text-sm font-medium text-[#202124]">
                                        No registrations yet
                                    </p>
                                    <p class="mt-1 text-xs text-[#5F6368]">
                                        New member registrations will appear here.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-layout.app>

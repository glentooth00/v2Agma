<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Online registrations
            </h1>
            <p class="mt-1 text-sm text-[#5F6368]">
                View all online AGMA registrations, check-in status, uploaded IDs, and QR codes.
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#3C4043]">
            <x-lucide-clipboard-list class="size-4 text-[#1A73E8]" />
            <span>{{ number_format($totalRegistrations) }} online {{ Str::plural('registration', $totalRegistrations) }}</span>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                    <x-lucide-clipboard-list class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Online</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($totalRegistrations) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Total registrations</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                    <x-lucide-user-check class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Present</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($checkedInCount) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Checked in</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                    <x-lucide-clock class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Awaiting</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($notCheckedInCount) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Not yet checked in</p>
        </div>

        <div class="rounded-2xl border border-[#DADCE0] bg-white p-5">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-full bg-[#F3E8FD] text-[#7627BB]">
                    <x-lucide-shield-alert class="size-5" />
                </div>
                <span class="text-xs font-medium text-[#5F6368]">Review</span>
            </div>
            <p class="mt-4 text-[28px] font-medium tracking-tight text-[#202124] tabular-nums">
                {{ number_format($pendingCount) }}
            </p>
            <p class="mt-0.5 text-sm text-[#5F6368]">Pending status</p>
        </div>

    </div>

    {{-- REGISTRATIONS TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

        {{-- TABLE HEADER & FILTERS --}}
        <div class="flex flex-col justify-between gap-4 border-b border-[#E8EAED] px-6 py-4 lg:flex-row lg:items-center">
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    Online registrations
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Member-consumers linked via membership ID
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                <div class="relative">
                    <x-lucide-search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search name, ID, or account..."
                        class="h-10 w-full rounded-full border border-[#DADCE0] bg-[#F8F9FA] pl-9 pr-4 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:bg-white focus:ring-2 focus:ring-[#1A73E8]/20 sm:w-64"
                    />
                </div>

                <select
                    wire:model.live="attendanceFilter"
                    class="h-10 rounded-full border border-[#DADCE0] bg-white px-4 text-sm text-[#3C4043] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                >
                    <option value="">All attendance</option>
                    <option value="checked_in">Checked in</option>
                    <option value="not_checked_in">Not yet checked in</option>
                </select>

                <select
                    wire:model.live="classificationFilter"
                    class="h-10 rounded-full border border-[#DADCE0] bg-white px-4 text-sm text-[#3C4043] outline-none transition focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                >
                    <option value="">All classifications</option>
                    <option value="residential">Residential</option>
                    <option value="juridical_public_building">Juridical / Public Building</option>
                </select>

                @if ($search !== '' || $attendanceFilter !== '' || $classificationFilter !== '')
                    <button
                        type="button"
                        wire:click="clearFilters"
                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-3.5 text-xs font-medium text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]"
                    >
                        <x-lucide-rotate-ccw class="size-3.5" />
                        Clear
                    </button>
                @endif
            </div>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-3">#</th>
                        <th class="whitespace-nowrap px-6 py-3">Member / Consumer</th>
                        <th class="whitespace-nowrap px-6 py-3">Membership ID</th>
                        <th class="whitespace-nowrap px-6 py-3">Account number</th>
                        <th class="whitespace-nowrap px-6 py-3">Classification</th>
                        <th class="whitespace-nowrap px-6 py-3">Registered</th>
                        <th class="whitespace-nowrap px-6 py-3">Attendance</th>
                        <th class="whitespace-nowrap px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse ($registrations as $registration)
                        @php
                            $member = $registration->member;

                            $fullName = $member
                                ? trim(
                                    collect([
                                        $member->firstname,
                                        $member->middlename,
                                        $member->lastname,
                                    ])
                                        ->filter(fn (mixed $value): bool => filled($value))
                                        ->implode(' ')
                                )
                                : '';

                            $initials = $member
                                ? collect([$member->firstname, $member->lastname])
                                    ->filter(fn (mixed $value): bool => filled($value))
                                    ->map(fn (string $value): string => strtoupper(substr(trim($value), 0, 1)))
                                    ->implode('')
                                : '?';

                            $isResidential = $registration->classification === 'residential';
                            $attendance = $registration->attendance;
                        @endphp

                        <tr wire:key="registration-{{ $registration->id }}" class="transition hover:bg-[#F8F9FA]">
                            <td class="whitespace-nowrap px-6 py-3.5 text-xs text-[#5F6368] tabular-nums">
                                {{ $registrations->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-xs font-medium text-[#1967D2]">
                                        {{ $initials ?: '?' }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#202124]">
                                            {{ $fullName !== '' ? $fullName : 'Member record not found' }}
                                        </p>
                                        <p class="text-xs text-[#5F6368]">
                                            {{ $member?->member_type ? strtoupper($member->member_type) : 'Consumer' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5 font-medium text-[#202124] tabular-nums">
                                {{ $registration->membership_id ?: '—' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368] tabular-nums">
                                {{ $registration->account_number ?: '—' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium {{ $isResidential ? 'bg-[#E8F0FE] text-[#1967D2]' : 'bg-[#F3E8FD] text-[#7627BB]' }}">
                                    {{ $isResidential ? 'Residential' : 'Juridical / Public Building' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5 text-xs text-[#5F6368]">
                                <p>{{ $registration->created_at?->format('M d, Y') ?? '—' }}</p>
                                <p class="text-[11px] text-[#80868B]">{{ $registration->created_at?->format('h:i A') ?? '' }}</p>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                @if ($attendance)
                                    <div class="space-y-0.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-2.5 py-1 text-[11px] font-medium text-[#137333]">
                                            <span class="size-1.5 rounded-full bg-[#1E8E3E]"></span>
                                            Checked in
                                        </span>
                                        <p class="pl-1 text-[11px] text-[#5F6368]">
                                            {{ $attendance->attended_at?->format('M d, Y h:i A') }}
                                            @if ($attendance->scanner)
                                                · {{ $attendance->scanner->assigned_station }}
                                            @endif
                                        </p>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FEF7E0] px-2.5 py-1 text-[11px] font-medium text-[#B06000]">
                                        <span class="size-1.5 rounded-full bg-[#F9AB00]"></span>
                                        Not yet checked in
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <a
                                    href="{{ route('registrations.show', $registration->id) }}"
                                    class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-xs font-medium text-[#1A73E8] transition hover:bg-[#E8F0FE]"
                                >
                                    View details
                                    <x-lucide-chevron-right class="size-3.5" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                    <x-lucide-inbox class="size-6" />
                                </div>
                                <h3 class="mt-3 text-sm font-medium text-[#202124]">
                                    No online registrations found
                                </h3>
                                <p class="mt-1 text-xs text-[#5F6368]">
                                    Try adjusting your search or filter criteria.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($registrations->hasPages())
            @php
                $currentPage = $registrations->currentPage();
                $lastPage = $registrations->lastPage();
                $window = 5;
                $startPage = max(1, $currentPage - 2);
                $endPage = min($lastPage, $startPage + $window - 1);
                $startPage = max(1, $endPage - $window + 1);
            @endphp

            <div class="flex flex-col justify-between gap-3 border-t border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
                <p class="text-xs text-[#5F6368] tabular-nums">
                    Showing <span class="font-medium text-[#202124]">{{ $registrations->firstItem() }}</span>–<span class="font-medium text-[#202124]">{{ $registrations->lastItem() }}</span> of <span class="font-medium text-[#202124]">{{ number_format($registrations->total()) }}</span>
                </p>

                <div class="flex flex-wrap items-center gap-1.5">
                    @if ($registrations->onFirstPage())
                        <button type="button" disabled
                            class="cursor-not-allowed rounded-full px-3 py-1.5 text-xs font-medium text-[#BDC1C6]">
                            Previous
                        </button>
                    @else
                        <button type="button"
                            wire:click="previousPage"
                            wire:loading.attr="disabled"
                            class="rounded-full px-3 py-1.5 text-xs font-medium text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]">
                            Previous
                        </button>
                    @endif

                    @foreach (range($startPage, $endPage) as $page)
                        @if ($page == $currentPage)
                            <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-full bg-[#E8F0FE] px-2.5 text-xs font-medium text-[#1967D2]">
                                {{ $page }}
                            </span>
                        @else
                            <button type="button"
                                wire:click="gotoPage({{ $page }})"
                                wire:loading.attr="disabled"
                                class="inline-flex h-8 min-w-8 items-center justify-center rounded-full px-2.5 text-xs font-medium text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach

                    @if ($registrations->hasMorePages())
                        <button type="button"
                            wire:click="nextPage"
                            wire:loading.attr="disabled"
                            class="rounded-full px-3 py-1.5 text-xs font-medium text-[#5F6368] transition hover:bg-[#F1F3F4] hover:text-[#202124]">
                            Next
                        </button>
                    @else
                        <button type="button" disabled
                            class="cursor-not-allowed rounded-full px-3 py-1.5 text-xs font-medium text-[#BDC1C6]">
                            Next
                        </button>
                    @endif
                </div>
            </div>
        @endif

    </div>

</div>

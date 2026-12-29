<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Members
            </h1>
            <p class="mt-1 text-sm text-[#5F6368]">
                Search, view, and manage registered member-consumers.
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#3C4043]">
            <x-lucide-users class="size-4 text-[#1A73E8]" />
            <span>{{ number_format($members->total()) }} members</span>
        </div>
    </div>

    {{-- SEARCH FILTERS --}}
    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

        <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
            <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                <x-lucide-search class="size-4" />
            </div>
            <div>
                <h2 class="text-sm font-medium text-[#202124]">
                    Search members
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Filter member records by name and membership status.
                </p>
            </div>
        </div>

        <form wire:submit.prevent="$refresh">
            <div class="p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    {{-- FIRST NAME --}}
                    <div>
                        <label for="firstname" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            First name
                        </label>
                        <div class="relative">
                            <x-lucide-user class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                            <input
                                type="text"
                                id="firstname"
                                wire:model="firstname"
                                placeholder="Search first name"
                                autocomplete="off"
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white pl-10 pr-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] hover:border-[#202124]/40 focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                            >
                        </div>
                    </div>

                    {{-- MIDDLE NAME --}}
                    <div>
                        <label for="middlename" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Middle name
                        </label>
                        <div class="relative">
                            <x-lucide-user-round class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                            <input
                                type="text"
                                id="middlename"
                                wire:model="middlename"
                                placeholder="Search middle name"
                                autocomplete="off"
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white pl-10 pr-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] hover:border-[#202124]/40 focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                            >
                        </div>
                    </div>

                    {{-- LAST NAME --}}
                    <div>
                        <label for="lastname" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Last name
                        </label>
                        <div class="relative">
                            <x-lucide-user-round class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#5F6368]" />
                            <input
                                type="text"
                                id="lastname"
                                wire:model="lastname"
                                placeholder="Search last name"
                                autocomplete="off"
                                class="h-10 w-full rounded-lg border border-[#DADCE0] bg-white pl-10 pr-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868B] hover:border-[#202124]/40 focus:border-[#1A73E8] focus:ring-2 focus:ring-[#1A73E8]/20"
                            >
                        </div>
                    </div>

                    {{-- MEMBERSHIP STATUS --}}
                    <div>
                        <label for="membership_status" class="mb-1.5 block text-xs font-medium text-[#5F6368]">
                            Membership status
                        </label>
                        <x-ui.select id="membership_status" wire:model="membership_status">
                            <x-ui.select-trigger
                                class="h-10 w-full rounded-lg border-[#DADCE0] bg-white text-sm text-[#202124]"
                                aria-label="Membership Status"
                            >
                                <x-ui.select-value placeholder="All statuses" />
                            </x-ui.select-trigger>

                            <x-ui.select-content>
                                <x-ui.select-item value="">All statuses</x-ui.select-item>
                                <x-ui.select-item value="Active">Active</x-ui.select-item>
                                <x-ui.select-item value="Inactive">Inactive</x-ui.select-item>
                            </x-ui.select-content>
                        </x-ui.select>
                    </div>

                </div>

                {{-- SEARCH ACTIONS --}}
                <div class="mt-5 flex flex-col gap-3 border-t border-[#E8EAED] pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="flex items-center gap-1.5 text-xs text-[#5F6368]">
                        <x-lucide-info class="size-3.5 shrink-0" />
                        Enter one or more fields to filter the member directory.
                    </p>

                    <div class="flex items-center justify-end gap-2">
                        <button
                            type="button"
                            wire:click="clearSearch"
                            wire:loading.attr="disabled"
                            wire:target="clearSearch"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-4 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <x-lucide-rotate-ccw class="size-3.5" />
                            Clear
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="$refresh"
                            class="inline-flex h-9 items-center justify-center gap-2 rounded-full bg-[#1A73E8] px-5 text-xs font-medium text-white transition hover:bg-[#1557B0] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="$refresh" class="inline-flex items-center gap-1.5">
                                <x-lucide-search class="size-3.5" />
                                Search
                            </span>
                            <span wire:loading wire:target="$refresh" class="inline-flex items-center gap-1.5">
                                <x-lucide-loader-circle class="size-3.5 animate-spin" />
                                Searching...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- MEMBERS TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">

        <div class="flex flex-col justify-between gap-2 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-medium text-[#202124]">
                    Member directory
                </h2>
                <p class="mt-0.5 text-xs text-[#5F6368]">
                    Registered member-consumer records
                </p>
            </div>
            <span class="text-xs text-[#5F6368] tabular-nums">
                {{ number_format($members->total()) }} records found
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-3">#</th>
                        <th class="whitespace-nowrap px-6 py-3">Member</th>
                        <th class="whitespace-nowrap px-6 py-3">Membership type</th>
                        <th class="whitespace-nowrap px-6 py-3">Status</th>
                        <th class="whitespace-nowrap px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse($members as $member)
                        @php
                            $type = strtoupper($member->member_type ?? '');

                            $badgeClass = match ($type) {
                                'SINGLE' => 'bg-[#E8F0FE] text-[#1967D2]',
                                'JOINT' => 'bg-[#E4F7FB] text-[#007B83]',
                                'JURIDICAL' => 'bg-[#F3E8FD] text-[#7627BB]',
                                default => 'bg-[#F1F3F4] text-[#5F6368]',
                            };

                            $fullName = trim(
                                ($member->firstname ?? '') . ' ' .
                                ($member->middlename ?? '') . ' ' .
                                ($member->lastname ?? '')
                            );

                            $initials = collect([
                                $member->firstname ?? '',
                                $member->lastname ?? '',
                            ])
                                ->filter()
                                ->map(fn ($name) => strtoupper(substr($name, 0, 1)))
                                ->implode('');

                            $membershipStatus = $member->membership_status ?? '—';

                            $statusClass = match (strtolower($membershipStatus)) {
                                'active' => 'bg-[#E6F4EA] text-[#137333]',
                                'inactive' => 'bg-[#FCE8E6] text-[#C5221F]',
                                default => 'bg-[#F1F3F4] text-[#5F6368]',
                            };

                            $statusDot = match (strtolower($membershipStatus)) {
                                'active' => 'bg-[#1E8E3E]',
                                'inactive' => 'bg-[#D93025]',
                                default => 'bg-[#80868B]',
                            };
                        @endphp

                        <tr wire:key="member-{{ $member->id }}" class="transition hover:bg-[#F8F9FA]">
                            <td class="whitespace-nowrap px-6 py-3.5 text-xs text-[#5F6368] tabular-nums">
                                {{ $members->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-xs font-medium text-[#1967D2]">
                                        {{ $initials ?: '?' }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#202124]">
                                            {{ $fullName ?: 'Unnamed Member' }}
                                        </p>
                                        <p class="text-xs text-[#5F6368]">Member-consumer</p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium {{ $badgeClass }}">
                                    {{ $type ?: '—' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium {{ $statusClass }}">
                                    <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                                    {{ $membershipStatus }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <a
                                    href="{{ route('members.show', $member->id) }}"
                                    class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-xs font-medium text-[#1A73E8] transition hover:bg-[#E8F0FE]"
                                >
                                    View details
                                    <x-lucide-chevron-right class="size-3.5" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                    <x-lucide-users class="size-6" />
                                </div>
                                <h3 class="mt-3 text-sm font-medium text-[#202124]">
                                    No members found
                                </h3>
                                <p class="mt-1 text-xs text-[#5F6368]">
                                    Try adjusting your search filters.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($members->hasPages())
            @php
                $currentPage = $members->currentPage();
                $lastPage = $members->lastPage();
                $window = 5;
                $startPage = max(1, $currentPage - 2);
                $endPage = min($lastPage, $startPage + $window - 1);
                $startPage = max(1, $endPage - $window + 1);
            @endphp

            <div class="flex flex-col justify-between gap-3 border-t border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
                <p class="text-xs text-[#5F6368] tabular-nums">
                    Showing <span class="font-medium text-[#202124]">{{ $members->firstItem() }}</span>–<span class="font-medium text-[#202124]">{{ $members->lastItem() }}</span> of <span class="font-medium text-[#202124]">{{ number_format($members->total()) }}</span>
                </p>

                <div class="flex flex-wrap items-center gap-1.5">
                    @if ($members->onFirstPage())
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

                    @if ($members->hasMorePages())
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

    {{-- INFORMATION NOTE --}}
    <div class="flex items-start gap-3 rounded-2xl border border-[#D2E3FC] bg-[#E8F0FE]/60 px-5 py-4">
        <x-lucide-shield-check class="mt-0.5 size-5 shrink-0 text-[#1A73E8]" />
        <div>
            <p class="text-sm font-medium text-[#1967D2]">
                Member information is protected
            </p>
            <p class="mt-0.5 text-xs leading-relaxed text-[#5F6368]">
                Member-consumer records should only be accessed by authorized personnel. Verify member details before confirming attendance.
            </p>
        </div>
    </div>

</div>

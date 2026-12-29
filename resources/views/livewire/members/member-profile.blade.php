<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- TOP BAR / BREADCRUMB --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-[#5F6368]">
                <a href="{{ route('members.index') }}" class="text-[#1A73E8] hover:underline">Members</a>
                <x-lucide-chevron-right class="size-3.5 text-[#80868B]" />
                <span>Profile</span>
            </div>

            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Member profile
            </h1>
        </div>

        <a
            href="{{ route('members.index') }}"
            class="inline-flex w-fit items-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
        >
            <x-lucide-arrow-left class="size-3.5" />
            Back to members
        </a>
    </div>

    {{-- PROFILE HERO + QR CODE (TOP RIGHT) --}}
    @php
        $type = strtoupper($member->member_type ?? '');

        $badgeClass = match ($type) {
            'SINGLE' => 'bg-[#E8F0FE] text-[#1967D2]',
            'JOINT' => 'bg-[#E4F7FB] text-[#007B83]',
            'JURIDICAL' => 'bg-[#F3E8FD] text-[#7627BB]',
            default => 'bg-[#F1F3F4] text-[#5F6368]',
        };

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

    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex flex-col gap-6 p-6 lg:flex-row lg:items-start lg:justify-between">

            {{-- LEFT: MEMBER SUMMARY --}}
            <div class="flex min-w-0 flex-1 flex-col gap-5 sm:flex-row sm:items-start">
                <div class="flex size-20 shrink-0 items-center justify-center rounded-full bg-[#1A73E8] text-2xl font-medium text-white">
                    {{ $initials }}
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-2xl font-medium tracking-tight text-[#202124]">
                            {{ $fullName }}
                        </h2>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="inline-flex w-24 items-center justify-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-2.5 py-1.5 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                            >
                                <x-lucide-pencil class="size-3.5 shrink-0" />
                                Edit
                            </button>

                            <button
                                type="button"
                                class="inline-flex w-24 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-[#1557B0]"
                            >
                                <x-lucide-user-plus class="size-3.5 shrink-0" />
                                Register
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                            <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                            {{ $membershipStatus }}
                        </span>

                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $badgeClass }}">
                            {{ $type ?: '—' }}
                        </span>

                        @if ($registrations->isNotEmpty())
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F0FE] px-3 py-1 text-xs font-medium text-[#1967D2]">
                                <x-lucide-clipboard-check class="size-3.5" />
                                AGMA Registered
                            </span>
                        @endif
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Membership ID
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124] tabular-nums">
                                {{ $member->membership_id ?: '—' }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Membership No.
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124] tabular-nums">
                                {{ $member->membership_no ?: '—' }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Contact Number
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124]">
                                {{ $member->contact_number ?: '—' }}
                            </p>
                        </div>
                    </div>

                    @if (filled($member->complete_address))
                        <div class="mt-4 flex items-start gap-2 text-sm text-[#5F6368]">
                            <x-lucide-map-pin class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                            <span>{{ $member->complete_address }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT: QR CODE WITH MEMBERSHIP ID --}}
            <div class="flex shrink-0 flex-col items-center rounded-2xl border border-[#E8EAED] bg-[#F8F9FA] p-5 text-center lg:w-52">
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                    Member QR
                </p>

                <div class="mt-3 flex h-36 w-36 items-center justify-center rounded-xl border border-[#DADCE0] bg-white p-2.5">
                    @if ($qrCode !== '')
                        <div class="h-full w-full [&_svg]:block [&_svg]:h-full [&_svg]:w-full">
                            {!! $qrCode !!}
                        </div>
                    @else
                        <div class="flex flex-col items-center gap-1.5 text-[#80868B]">
                            <x-lucide-qr-code class="size-8" />
                            <span class="text-[11px]">No ID</span>
                        </div>
                    @endif
                </div>

                <p class="mt-3 text-[10px] font-medium uppercase tracking-wider text-[#5F6368]">
                    Membership ID
                </p>
                <p class="mt-0.5 break-all text-xs font-medium text-[#202124] tabular-nums">
                    {{ $member->membership_id ?: '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- ALL MEMBER DATA SECTIONS (FLAT TYPOGRAPHY, NO INNER CARDS) --}}
    <div class="grid grid-cols-1 gap-6">
        @foreach ($sections as $section)
            <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
                <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                        <x-dynamic-component :component="'lucide-' . $section['icon']" class="size-4" />
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#202124]">
                            {{ $section['title'] }}
                        </h3>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            {{ $section['description'] }}
                        </p>
                    </div>
                </div>

                <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($section['fields'] as $field)
                        <div class="min-w-0">
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                {{ $field['label'] }}
                            </dt>
                            <dd class="mt-1 break-words text-sm {{ $field['value'] === '—' ? 'text-[#BDC1C6]' : 'font-medium text-[#202124]' }}">
                                {{ $field['value'] }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach
    </div>

    {{-- LINKED SERVICE ACCOUNTS --}}
    <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex flex-col justify-between gap-2 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#FEF7E0] text-[#B06000]">
                    <x-lucide-zap class="size-4" />
                </div>
                <div>
                    <h3 class="text-sm font-medium text-[#202124]">
                        Linked service accounts
                    </h3>
                    <p class="mt-0.5 text-xs text-[#5F6368]">
                        Electric service accounts associated with this Membership ID.
                    </p>
                </div>
            </div>

            <span class="w-fit rounded-full bg-[#F1F3F4] px-3 py-1 text-xs font-medium text-[#3C4043]">
                {{ $accounts->count() }} {{ Str::plural('account', $accounts->count()) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="px-6 py-3">Customer ID</th>
                        <th class="px-6 py-3">Account number</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Meter no.</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Address</th>
                        <th class="px-6 py-3">Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse ($accounts as $account)
                        <tr class="hover:bg-[#F8F9FA]">
                            <td class="whitespace-nowrap px-6 py-3.5 font-medium text-[#202124] tabular-nums">
                                {{ $account->c_id ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368] tabular-nums">
                                {{ $account->c_accountnumber ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368]">
                                {{ $account->type ?: $account->c_type ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368] tabular-nums">
                                {{ $account->ced_meternumber ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368]">
                                {{ $account->status_description ?: $account->c_status ?: '—' }}
                            </td>
                            <td class="px-6 py-3.5 text-[#5F6368]">
                                {{ $account->complete_address ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 font-medium text-[#202124] tabular-nums">
                                {{ $account->balance !== null && $account->balance !== '' ? $account->balance : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-xs text-[#5F6368]">
                                No linked service accounts found for this member.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- AGMA REGISTRATION & ATTENDANCE --}}
    <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex flex-col justify-between gap-2 border-b border-[#E8EAED] px-6 py-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E6F4EA] text-[#1E8E3E]">
                    <x-lucide-user-check class="size-4" />
                </div>
                <div>
                    <h3 class="text-sm font-medium text-[#202124]">
                        AGMA registration &amp; attendance
                    </h3>
                    <p class="mt-0.5 text-xs text-[#5F6368]">
                        Online registration records and assembly check-in history.
                    </p>
                </div>
            </div>

            <span class="w-fit rounded-full bg-[#F1F3F4] px-3 py-1 text-xs font-medium text-[#3C4043]">
                {{ $registrations->count() }} {{ Str::plural('record', $registrations->count()) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="border-b border-[#E8EAED] bg-[#F8F9FA] text-xs font-medium text-[#5F6368]">
                    <tr>
                        <th class="px-6 py-3">Account number</th>
                        <th class="px-6 py-3">Classification</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Registered at</th>
                        <th class="px-6 py-3">Attendance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EAED]">
                    @forelse ($registrations as $registration)
                        <tr class="hover:bg-[#F8F9FA]">
                            <td class="whitespace-nowrap px-6 py-3.5 font-medium text-[#202124] tabular-nums">
                                {{ $registration->account_number ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368]">
                                {{ Str::of($registration->classification)->replace('_', ' ')->title() }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368]">
                                {{ Str::of($registration->registration_type)->replace('_', ' ')->title() }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="inline-flex rounded-full bg-[#E8F0FE] px-2.5 py-1 text-xs font-medium text-[#1967D2]">
                                    {{ Str::title($registration->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-[#5F6368]">
                                {{ $registration->created_at?->format('M d, Y h:i A') ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5">
                                @if ($registration->attendance)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-2.5 py-1 text-xs font-medium text-[#137333]">
                                        <span class="size-1.5 rounded-full bg-[#1E8E3E]"></span>
                                        Checked in {{ $registration->attendance->attended_at?->format('M d, Y h:i A') }}
                                    </span>
                                @else
                                    <span class="text-xs text-[#5F6368]">Not yet checked in</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-[#5F6368]">
                                No AGMA registration records found for this member.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

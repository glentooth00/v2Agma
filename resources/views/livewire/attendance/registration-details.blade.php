<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- TOP BAR / BREADCRUMB --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-[#5F6368]">
                <a href="{{ route('registrations.index') }}" class="text-[#1A73E8] hover:underline">Registrations</a>
                <x-lucide-chevron-right class="size-3.5 text-[#80868B]" />
                <span>Registration details</span>
            </div>

            <h1 class="text-[22px] font-medium tracking-tight text-[#202124]">
                Registration details
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($member)
                <a
                    href="{{ route('members.show', $member->id) }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#1A73E8] transition hover:bg-[#E8F0FE]"
                >
                    <x-lucide-user-round class="size-3.5" />
                    Full member profile
                </a>
            @endif

            <a
                href="{{ route('registrations.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
            >
                <x-lucide-arrow-left class="size-3.5" />
                Back to registrations
            </a>
        </div>
    </div>

    {{-- HERO SUMMARY + QR CODE (TOP RIGHT) --}}
    @php
        $isResidential = $registration->classification === 'residential';
        $attendance = $registration->attendance;
    @endphp

    <div class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
        <div class="flex flex-col gap-6 p-6 lg:flex-row lg:items-start lg:justify-between">

            {{-- LEFT: MEMBER & REGISTRATION SUMMARY --}}
            <div class="flex min-w-0 flex-1 flex-col gap-5 sm:flex-row sm:items-start">
                <div class="flex size-20 shrink-0 items-center justify-center rounded-full bg-[#1A73E8] text-2xl font-medium text-white">
                    {{ $initials }}
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl font-medium tracking-tight text-[#202124]">
                        {{ $fullName }}
                    </h2>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        @if ($attendance)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F4EA] px-3 py-1 text-xs font-medium text-[#137333]">
                                <span class="size-1.5 rounded-full bg-[#1E8E3E]"></span>
                                Checked in
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FEF7E0] px-3 py-1 text-xs font-medium text-[#B06000]">
                                <span class="size-1.5 rounded-full bg-[#F9AB00]"></span>
                                Not yet checked in
                            </span>
                        @endif

                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $isResidential ? 'bg-[#E8F0FE] text-[#1967D2]' : 'bg-[#F3E8FD] text-[#7627BB]' }}">
                            {{ $isResidential ? 'Residential' : 'Juridical / Public Building' }}
                        </span>

                        <span class="inline-flex items-center rounded-full bg-[#F1F3F4] px-3 py-1 text-xs font-medium text-[#3C4043]">
                            Status: {{ Str::title($registration->status) }}
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Membership ID
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124] tabular-nums">
                                {{ $registration->membership_id ?: '—' }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Registered account number
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124] tabular-nums">
                                {{ $registration->account_number ?: '—' }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">
                                Contact number
                            </p>
                            <p class="mt-1 truncate text-sm font-medium text-[#202124]">
                                {{ $member?->contact_number ?: '—' }}
                            </p>
                        </div>
                    </div>

                    @if ($completeAddress !== '')
                        <div class="mt-4 flex items-start gap-2 text-sm text-[#5F6368]">
                            <x-lucide-map-pin class="mt-0.5 size-4 shrink-0 text-[#1A73E8]" />
                            <span>{{ $completeAddress }}</span>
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
                    {{ $registration->membership_id ?: '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- REGISTRATION & MEMBER INFO + ID ATTACHMENT --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- LEFT 2 COLS: DETAILS --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- ONLINE REGISTRATION DETAILS --}}
            <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
                <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                        <x-lucide-clipboard-list class="size-4" />
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#202124]">
                            Online registration details
                        </h3>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            Information submitted during AGMA online registration
                        </p>
                    </div>
                </div>

                <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Registration type</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124]">
                            {{ Str::of($registration->registration_type)->replace('_', ' ')->title() }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Classification</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124]">
                            {{ Str::of($registration->classification)->replace('_', ' ')->title() }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Verification status</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124]">
                            {{ Str::title($registration->status) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Account number</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124] tabular-nums">
                            {{ $registration->account_number ?: '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Date of birth</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124]">
                            {{ $registration->date_of_birth ? \Illuminate\Support\Carbon::parse($registration->date_of_birth)->format('M d, Y') : '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Registered at</dt>
                        <dd class="mt-1 text-sm font-medium text-[#202124]">
                            {{ $registration->created_at?->format('M d, Y h:i A') ?? '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Street</dt>
                        <dd class="mt-1 text-sm {{ filled($registration->street) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">
                            {{ $registration->street ?: '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Barangay</dt>
                        <dd class="mt-1 text-sm {{ filled($registration->brgy) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">
                            {{ $registration->brgy ?: '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">District</dt>
                        <dd class="mt-1 text-sm {{ filled($registration->district) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">
                            {{ $registration->district ?: '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Municipality</dt>
                        <dd class="mt-1 text-sm {{ filled($registration->municipality) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">
                            {{ $registration->municipality ?: '—' }}
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- MEMBER RECORD SUMMARY --}}
            <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
                <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                        <x-lucide-user-round class="size-4" />
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#202124]">
                            Member record
                        </h3>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            Matched consumer information from the member directory
                        </p>
                    </div>
                </div>

                @if ($member)
                    <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">First name</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">{{ $member->firstname ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Middle name</dt>
                            <dd class="mt-1 text-sm {{ filled($member->middlename) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">{{ $member->middlename ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Last name</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">{{ $member->lastname ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Membership no.</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124] tabular-nums">{{ $member->membership_no ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Member type</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">{{ $member->member_type ? strtoupper($member->member_type) : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Membership status</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">{{ $member->membership_status ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Gender</dt>
                            <dd class="mt-1 text-sm {{ filled($member->gender) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">{{ $member->gender ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Civil status</dt>
                            <dd class="mt-1 text-sm {{ filled($member->civil_status) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">{{ $member->civil_status ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Contact number</dt>
                            <dd class="mt-1 text-sm {{ filled($member->contact_number) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">{{ $member->contact_number ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Complete address</dt>
                            <dd class="mt-1 text-sm {{ filled($member->complete_address) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">{{ $member->complete_address ?: '—' }}</dd>
                        </div>
                    </dl>
                @else
                    <div class="px-6 py-10 text-center text-sm text-[#5F6368]">
                        No matching member record found for Membership ID <span class="font-medium text-[#202124]">{{ $registration->membership_id }}</span>.
                    </div>
                @endif
            </section>

            {{-- ATTENDANCE DETAILS --}}
            <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
                <div class="flex items-center gap-3 border-b border-[#E8EAED] px-6 py-4">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full {{ $attendance ? 'bg-[#E6F4EA] text-[#1E8E3E]' : 'bg-[#FEF7E0] text-[#B06000]' }}">
                        <x-lucide-user-check class="size-4" />
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#202124]">
                            Attendance check-in
                        </h3>
                        <p class="mt-0.5 text-xs text-[#5F6368]">
                            Scanner verification and assembly attendance timestamp
                        </p>
                    </div>
                </div>

                @if ($attendance)
                    <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Checked in at</dt>
                            <dd class="mt-1 text-sm font-medium text-[#137333]">
                                {{ $attendance->attended_at?->format('M d, Y h:i A') ?? '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Attendance type</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">
                                {{ $attendance->attendance_type ? Str::of($attendance->attendance_type)->replace('_', ' ')->title() : '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Scanner station</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">
                                {{ $attendance->scanner?->assigned_station ?: '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Verified by</dt>
                            <dd class="mt-1 text-sm font-medium text-[#202124]">
                                @if ($attendance->scanner)
                                    {{ trim($attendance->scanner->firstname . ' ' . $attendance->scanner->lastname) }}
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#5F6368]">Device ID</dt>
                            <dd class="mt-1 text-sm {{ filled($attendance->device_id) ? 'font-medium text-[#202124]' : 'text-[#BDC1C6]' }}">
                                {{ $attendance->device_id ?: '—' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <div class="px-6 py-10 text-center">
                        <p class="text-sm font-medium text-[#202124]">Not yet checked in</p>
                        <p class="mt-1 text-xs text-[#5F6368]">
                            Scan the member's QR code at the assembly entrance to record attendance.
                        </p>
                    </div>
                @endif
            </section>

        </div>

        {{-- RIGHT COL: UPLOADED VALID ID ATTACHMENT --}}
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-[#DADCE0] bg-white">
                <div class="flex items-center justify-between border-b border-[#E8EAED] px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8F0FE] text-[#1A73E8]">
                            <x-lucide-id-card class="size-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-[#202124]">
                                Valid ID attachment
                            </h3>
                            <p class="mt-0.5 text-xs text-[#5F6368]">
                                Uploaded identification document
                            </p>
                        </div>
                    </div>

                    @if ($validIdExtension !== '')
                        <span class="rounded-full bg-[#F1F3F4] px-2.5 py-0.5 text-[10px] font-medium uppercase text-[#5F6368]">
                            {{ $validIdExtension }}
                        </span>
                    @endif
                </div>

                <div class="p-6">
                    @if ($validIdExists && $validIdUrl)
                        @if ($isImage)
                            <a href="{{ $validIdUrl }}" target="_blank" rel="noopener noreferrer" class="group block overflow-hidden rounded-xl border border-[#DADCE0] bg-[#F8F9FA]">
                                <img
                                    src="{{ $validIdUrl }}"
                                    alt="Valid ID for {{ $fullName }}"
                                    class="max-h-[460px] w-full object-contain transition duration-200 group-hover:scale-[1.01]"
                                >
                            </a>
                        @elseif ($isPdf)
                            <div class="overflow-hidden rounded-xl border border-[#DADCE0] bg-[#F8F9FA]">
                                <iframe
                                    src="{{ $validIdUrl }}"
                                    title="Valid ID PDF for {{ $fullName }}"
                                    class="h-[460px] w-full"
                                ></iframe>
                            </div>
                        @else
                            <div class="rounded-xl border border-[#DADCE0] bg-[#F8F9FA] p-6 text-center">
                                <x-lucide-file-text class="mx-auto size-10 text-[#5F6368]" />
                                <p class="mt-2 text-sm font-medium text-[#202124]">Document uploaded</p>
                                <p class="mt-1 text-xs text-[#5F6368]">Open or download the file to view it.</p>
                            </div>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a
                                href="{{ $validIdUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full bg-[#1A73E8] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#1557B0]"
                            >
                                <x-lucide-external-link class="size-3.5" />
                                Open full size
                            </a>

                            <a
                                href="{{ $validIdUrl }}"
                                download
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full border border-[#DADCE0] bg-white px-4 py-2 text-xs font-medium text-[#3C4043] transition hover:bg-[#F1F3F4]"
                            >
                                <x-lucide-download class="size-3.5" />
                                Download
                            </a>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-[#DADCE0] bg-[#F8F9FA] px-5 py-12 text-center">
                            <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#F1F3F4] text-[#5F6368]">
                                <x-lucide-image-off class="size-5" />
                            </div>
                            <p class="mt-3 text-sm font-medium text-[#202124]">
                                No ID attachment available
                            </p>
                            <p class="mt-1 text-xs text-[#5F6368]">
                                @if (filled($registration->valid_id_path))
                                    The uploaded file could not be found in storage.
                                @else
                                    No valid ID was uploaded for this registration.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

    </div>

</div>

<?php

namespace App\Livewire\Attendance;

use App\Models\AgmaRegistration;
use Devxisas\QrStudio\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layout.app', ['title' => 'Registration Details'])]
class RegistrationDetails extends Component
{
    public int $registrationId;

    public function mount(int $registration): void
    {
        $this->registrationId = $registration;
    }

    public function render(): View
    {
        $registration = AgmaRegistration::query()
            ->select([
                'id',
                'registration_type',
                'classification',
                'membership_id',
                'account_number',
                'district',
                'brgy',
                'street',
                'municipality',
                'date_of_birth',
                'status',
                'valid_id_path',
                'created_at',
                'updated_at',
            ])
            ->with([
                'member:id,membership_id,membership_no,firstname,middlename,lastname,suffixname,fullname,member_type,membership_status,contact_number,complete_address,birthdate,gender,civil_status',
                'attendance:id,agma_registration_id,attended_at,attendance_type,scanner_user_id,device_id',
                'attendance.scanner:id,firstname,middlename,lastname,username,assigned_station',
            ])
            ->findOrFail($this->registrationId);

        $member = $registration->member;

        $fullName = $member
            ? trim(
                collect([
                    $member->firstname,
                    $member->middlename,
                    $member->lastname,
                    $member->suffixname,
                ])
                    ->filter(fn (mixed $value): bool => filled($value))
                    ->implode(' ')
            )
            : '';

        if ($fullName === '' && filled($member?->fullname)) {
            $fullName = (string) $member->fullname;
        }

        $initials = $member
            ? collect([$member->firstname, $member->lastname])
                ->filter(fn (mixed $value): bool => filled($value))
                ->map(fn (string $value): string => strtoupper(substr(trim($value), 0, 1)))
                ->implode('')
            : '?';

        $completeAddress = collect([
            $registration->street,
            $registration->brgy,
            $registration->district,
            $registration->municipality,
        ])
            ->filter(fn (mixed $value): bool => filled($value))
            ->implode(', ');

        if ($completeAddress === '' && filled($member?->complete_address)) {
            $completeAddress = (string) $member->complete_address;
        }

        $qrCode = filled($registration->membership_id)
            ? (string) QrCode::size(180)->margin(0)->generate($registration->membership_id)
            : '';

        $validIdPath = $registration->valid_id_path;
        $validIdExists = filled($validIdPath) && Storage::disk('public')->exists($validIdPath);
        $validIdUrl = filled($validIdPath) ? asset('storage/'.$validIdPath) : null;
        $validIdExtension = filled($validIdPath) ? strtolower(pathinfo($validIdPath, PATHINFO_EXTENSION)) : '';
        $isPdf = $validIdExtension === 'pdf';
        $isImage = in_array($validIdExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);

        return view('livewire.attendance.registration-details', [
            'registration' => $registration,
            'member' => $member,
            'fullName' => $fullName !== '' ? $fullName : 'Unknown Member',
            'initials' => $initials !== '' ? $initials : '?',
            'completeAddress' => $completeAddress,
            'qrCode' => $qrCode,
            'validIdExists' => $validIdExists,
            'validIdUrl' => $validIdUrl,
            'validIdExtension' => $validIdExtension,
            'isPdf' => $isPdf,
            'isImage' => $isImage,
        ]);
    }
}

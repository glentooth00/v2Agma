<?php

namespace App\Livewire\Members;

use App\Models\AgmaRegistration;
use App\Models\Member;
use Devxisas\QrStudio\Facades\QrCode;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layout.app', ['title' => 'Member Profile'])]
class MemberProfile extends Component
{
    public int $memberId;

    public function mount(int $member): void
    {
        $this->memberId = $member;
    }

    public function render(): View
    {
        $member = Member::query()->findOrFail($this->memberId);

        $qrCode = filled($member->membership_id)
            ? (string) QrCode::size(180)->margin(0)->generate($member->membership_id)
            : '';

        $accounts = filled($member->membership_id)
            ? DB::table('customer_details')
                ->select([
                    'c_id',
                    'c_accountnumber',
                    'c_status',
                    'status_description',
                    'c_type',
                    'type',
                    'complete_address',
                    'ced_meternumber',
                    'meterStatus',
                    'c_mobilenumber',
                    'c_emailaddress',
                    'balance',
                ])
                ->where('tracking_number', $member->membership_id)
                ->orderBy('c_id')
                ->get()
            : collect();

        $registrations = filled($member->membership_id)
            ? AgmaRegistration::query()
                ->select([
                    'id',
                    'registration_type',
                    'classification',
                    'membership_id',
                    'account_number',
                    'status',
                    'date_of_birth',
                    'created_at',
                ])
                ->with('attendance:id,agma_registration_id,attended_at,attendance_type,device_id')
                ->where('membership_id', $member->membership_id)
                ->latest('id')
                ->get()
            : collect();

        $sections = $this->buildSections($member);

        $fullName = trim(
            collect([
                $member->firstname,
                $member->middlename,
                $member->lastname,
                $member->suffixname,
            ])
                ->filter(fn (mixed $value): bool => filled($value))
                ->implode(' ')
        );

        if ($fullName === '' && filled($member->fullname)) {
            $fullName = (string) $member->fullname;
        }

        $initials = collect([$member->firstname, $member->lastname])
            ->filter(fn (mixed $value): bool => filled($value))
            ->map(fn (string $value): string => strtoupper(substr(trim($value), 0, 1)))
            ->implode('');

        return view('livewire.members.member-profile', [
            'member' => $member,
            'fullName' => $fullName !== '' ? $fullName : 'Unnamed Member',
            'initials' => $initials !== '' ? $initials : '?',
            'qrCode' => $qrCode,
            'sections' => $sections,
            'accounts' => $accounts,
            'registrations' => $registrations,
        ]);
    }

    /**
     * Organize all member attributes into labeled display sections.
     *
     * @return Collection<int, array{title: string, description: string, icon: string, fields: array<int, array{label: string, value: string, raw_key: string}>}>
     */
    private function buildSections(Member $member): Collection
    {
        $attributes = $member->getAttributes();
        $mappedKeys = [];

        $makeField = function (string $key, ?string $label = null, string $type = 'text') use ($attributes, &$mappedKeys): array {
            $mappedKeys[$key] = true;
            $raw = $attributes[$key] ?? null;

            return [
                'raw_key' => $key,
                'label' => $label ?? Str::of($key)->replace('_', ' ')->title()->toString(),
                'value' => $this->formatValue($raw, $type),
            ];
        };

        $sections = collect([
            [
                'title' => 'Membership Details',
                'description' => 'Core cooperative membership, approval, and seminar records.',
                'icon' => 'id-card',
                'fields' => [
                    $makeField('membership_id', 'Membership ID'),
                    $makeField('membership_no', 'Membership No.'),
                    $makeField('member_type', 'Member Type'),
                    $makeField('membership_type', 'Membership Type'),
                    $makeField('membership_status', 'Membership Status'),
                    $makeField('is_juridical', 'Is Juridical'),
                    $makeField('client', 'Client'),
                    $makeField('board_resolution_no', 'Board Resolution No.'),
                    $makeField('br_no', 'BR No.'),
                    $makeField('br_date', 'BR Date', 'date'),
                    $makeField('membership_date', 'Membership Date', 'date'),
                    $makeField('date_member_registration', 'Date Member Registration', 'datetime'),
                    $makeField('date_member_approved', 'Date Member Approved', 'date'),
                    $makeField('seminar_schedule', 'Seminar Schedule'),
                    $makeField('online_seminar', 'Online Seminar'),
                    $makeField('pms', 'PMS'),
                    $makeField('pms_control_number', 'PMS Control Number'),
                    $makeField('requested_by', 'Requested By'),
                ],
            ],
            [
                'title' => 'Personal Information',
                'description' => 'Member identity, demographics, and contact profile.',
                'icon' => 'user-round',
                'fields' => [
                    $makeField('firstname', 'First Name'),
                    $makeField('middlename', 'Middle Name'),
                    $makeField('lastname', 'Last Name'),
                    $makeField('suffixname', 'Suffix'),
                    $makeField('fullname', 'Full Name'),
                    $makeField('gender', 'Gender'),
                    $makeField('birthdate', 'Birthdate', 'date'),
                    $makeField('nationality', 'Nationality'),
                    $makeField('civil_status', 'Civil Status'),
                    $makeField('civil_status_code', 'Civil Status Code'),
                    $makeField('civil_status_desc', 'Civil Status Description'),
                    $makeField('marital_status', 'Marital Status'),
                    $makeField('contact_number', 'Contact Number'),
                    $makeField('profession', 'Profession'),
                    $makeField('occupation', 'Occupation'),
                    $makeField('organization', 'Organization'),
                    $makeField('affiliation', 'Affiliation'),
                    $makeField('bill_delivery', 'Bill Delivery'),
                    $makeField('property_ownership', 'Property Ownership'),
                    $makeField('connected_load', 'Connected Load'),
                ],
            ],
            [
                'title' => 'Primary Address',
                'description' => 'Registered residential or establishment location.',
                'icon' => 'map-pin',
                'fields' => [
                    $makeField('complete_address', 'Complete Address'),
                    $makeField('house_number', 'House Number'),
                    $makeField('building_floor', 'Building / Floor'),
                    $makeField('street', 'Street'),
                    $makeField('subdivision', 'Subdivision'),
                    $makeField('landmark', 'Landmark'),
                    $makeField('brgy', 'Barangay'),
                    $makeField('brgy_code', 'Barangay Code'),
                    $makeField('municipality', 'Municipality'),
                    $makeField('municipality_code', 'Municipality Code'),
                    $makeField('district', 'District'),
                    $makeField('district_code', 'District Code'),
                    $makeField('province', 'Province'),
                    $makeField('province_code', 'Province Code'),
                ],
            ],
            [
                'title' => 'Secondary Member & Address',
                'description' => 'Joint member details and secondary address information.',
                'icon' => 'users',
                'fields' => [
                    $makeField('secondary_firstname', 'Secondary First Name'),
                    $makeField('secondary_middlename', 'Secondary Middle Name'),
                    $makeField('secondary_lastname', 'Secondary Last Name'),
                    $makeField('secondary_house_number', 'Secondary House Number'),
                    $makeField('secondary_building_floor', 'Secondary Building / Floor'),
                    $makeField('secondary_street', 'Secondary Street'),
                    $makeField('secondary_subdivision', 'Secondary Subdivision'),
                    $makeField('secondary_landmark', 'Secondary Landmark'),
                    $makeField('secondary_permanent_brgy', 'Secondary Permanent Barangay'),
                    $makeField('secondary_permanent_brgy_code', 'Secondary Barangay Code'),
                    $makeField('secondary_district', 'Secondary District'),
                    $makeField('secondary_district_code', 'Secondary District Code'),
                ],
            ],
            [
                'title' => 'Business / Juridical Information',
                'description' => 'Establishment details for juridical or commercial accounts.',
                'icon' => 'building-2',
                'fields' => [
                    $makeField('establishment_name', 'Establishment Name'),
                    $makeField('trade_name', 'Trade Name'),
                    $makeField('business_style', 'Business Style'),
                ],
            ],
            [
                'title' => 'Contact Person',
                'description' => 'Authorized representative and alternate contact numbers.',
                'icon' => 'phone',
                'fields' => [
                    $makeField('contactperson_firstname', 'First Name'),
                    $makeField('contactperson_middlename', 'Middle Name'),
                    $makeField('contactperson_lastname', 'Last Name'),
                    $makeField('contactperson_suffix', 'Suffix'),
                    $makeField('contact_birthdate', 'Birthdate', 'date'),
                    $makeField('contactperson_position', 'Position'),
                    $makeField('contact_emailaddress', 'Email Address'),
                    $makeField('contact_emailaddress2', 'Alternate Email Address'),
                    $makeField('contact_telno', 'Telephone No.'),
                    $makeField('contact_telno2', 'Alternate Telephone No.'),
                    $makeField('contact_mobileno', 'Mobile No.'),
                    $makeField('contact_mobileno2', 'Alternate Mobile No.'),
                ],
            ],
            [
                'title' => 'Family Information',
                'description' => 'Parent details recorded on the member profile.',
                'icon' => 'heart-handshake',
                'fields' => [
                    $makeField('father_fullname', 'Father Full Name'),
                    $makeField('father_firstname', 'Father First Name'),
                    $makeField('father_middlename', 'Father Middle Name'),
                    $makeField('father_lastname', 'Father Last Name'),
                    $makeField('father_deceased', 'Father Deceased', 'bool'),
                    $makeField('mother_maiden_name', 'Mother Maiden Name'),
                    $makeField('mother_firstname', 'Mother First Name'),
                    $makeField('mother_middlename', 'Mother Middle Name'),
                    $makeField('mother_lastname', 'Mother Last Name'),
                    $makeField('mother_deceased', 'Mother Deceased', 'bool'),
                ],
            ],
            [
                'title' => 'Termination & System Audit',
                'description' => 'Membership termination details and database record timestamps.',
                'icon' => 'file-clock',
                'fields' => [
                    $makeField('termination_date', 'Termination Date', 'datetime'),
                    $makeField('termination_br_no', 'Termination BR No.'),
                    $makeField('termination_br_date', 'Termination BR Date', 'date'),
                    $makeField('sysentrydate', 'System Entry Date', 'datetime'),
                    $makeField('modifieddate', 'Modified Date', 'datetime'),
                    $makeField('modifiedby', 'Modified By'),
                    $makeField('id', 'Record ID'),
                ],
            ],
        ]);

        // Include any unexpected columns from the database so nothing is ever hidden.
        $extraKeys = array_diff(array_keys($attributes), array_keys($mappedKeys));

        if ($extraKeys !== []) {
            $sections->push([
                'title' => 'Additional Fields',
                'description' => 'Other fields stored on this member record.',
                'icon' => 'list',
                'fields' => array_values(array_map(
                    fn (string $key): array => $makeField($key),
                    $extraKeys
                )),
            ]);
        }

        return $sections;
    }

    private function formatValue(mixed $value, string $type): string
    {
        if ($value === null || trim((string) $value) === '') {
            return '—';
        }

        if ($type === 'bool') {
            return ((int) $value === 1 || $value === true || strtolower((string) $value) === 'yes')
                ? 'Yes'
                : 'No';
        }

        if ($type === 'date' || $type === 'datetime') {
            $str = trim((string) $value);
            if (str_starts_with($str, '0000-00-00')) {
                return '—';
            }

            try {
                $carbon = Carbon::parse($str);

                return $type === 'date'
                    ? $carbon->format('M d, Y')
                    : $carbon->format('M d, Y h:i A');
            } catch (\Throwable) {
                return $str;
            }
        }

        return (string) $value;
    }
}

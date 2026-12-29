<?php

namespace App\Livewire\Attendance;

use App\Models\AgmaAttendance;
use App\Models\AgmaRegistration;
use App\Models\Member;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layout.app', ['title' => 'Registrations'])]
class AttendanceIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $attendanceFilter = '';

    public string $classificationFilter = '';

    public function updating(string $property): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'attendanceFilter', 'classificationFilter']);
        $this->resetPage();
    }

    public function render(): View
    {
        $search = trim($this->search);

        $baseOnlineQuery = AgmaRegistration::query()
            ->where('registration_type', 'online_registration');

        $totalRegistrations = (clone $baseOnlineQuery)->count();
        $checkedInCount = AgmaAttendance::query()
            ->whereHas('registration', fn ($query) => $query->where('registration_type', 'online_registration'))
            ->count();
        $notCheckedInCount = max(0, $totalRegistrations - $checkedInCount);
        $pendingCount = (clone $baseOnlineQuery)->where('status', 'pending')->count();

        $query = AgmaRegistration::query()
            ->select([
                'id',
                'registration_type',
                'classification',
                'membership_id',
                'account_number',
                'status',
                'created_at',
            ])
            ->with([
                'member:id,membership_id,firstname,middlename,lastname,suffixname,member_type,membership_status',
                'attendance:id,agma_registration_id,attended_at,attendance_type,scanner_user_id',
                'attendance.scanner:id,firstname,lastname,assigned_station',
            ])
            ->where('registration_type', 'online_registration')
            ->when($this->classificationFilter !== '', function ($q): void {
                $q->where('classification', $this->classificationFilter);
            })
            ->when($this->attendanceFilter === 'checked_in', function ($q): void {
                $q->whereHas('attendance');
            })
            ->when($this->attendanceFilter === 'not_checked_in', function ($q): void {
                $q->whereDoesntHave('attendance');
            });

        if ($search !== '') {
            // Query member IDs separately to avoid utf8mb3/utf8mb4 collation mismatch across tables.
            $matchedMembershipIds = Member::query()
                ->select('membership_id')
                ->where(function ($q) use ($search): void {
                    $q->where('firstname', 'LIKE', $search.'%')
                        ->orWhere('middlename', 'LIKE', $search.'%')
                        ->orWhere('lastname', 'LIKE', $search.'%')
                        ->orWhere('membership_id', 'LIKE', $search.'%');
                })
                ->limit(200)
                ->pluck('membership_id')
                ->filter()
                ->values()
                ->all();

            if ($matchedMembershipIds === []) {
                $matchedMembershipIds = Member::query()
                    ->select('membership_id')
                    ->where(function ($q) use ($search): void {
                        $q->where('firstname', 'LIKE', '%'.$search.'%')
                            ->orWhere('middlename', 'LIKE', '%'.$search.'%')
                            ->orWhere('lastname', 'LIKE', '%'.$search.'%')
                            ->orWhere('fullname', 'LIKE', '%'.$search.'%');
                    })
                    ->limit(200)
                    ->pluck('membership_id')
                    ->filter()
                    ->values()
                    ->all();
            }

            $query->where(function ($q) use ($search, $matchedMembershipIds): void {
                $q->where('membership_id', 'LIKE', '%'.$search.'%')
                    ->orWhere('account_number', 'LIKE', '%'.$search.'%');

                if ($matchedMembershipIds !== []) {
                    $q->orWhereIn('membership_id', $matchedMembershipIds);
                }
            });
        }

        $registrations = $query
            ->latest('id')
            ->paginate(10);

        return view('livewire.attendance.attendance-index', [
            'registrations' => $registrations,
            'totalRegistrations' => $totalRegistrations,
            'checkedInCount' => $checkedInCount,
            'notCheckedInCount' => $notCheckedInCount,
            'pendingCount' => $pendingCount,
        ]);
    }
}

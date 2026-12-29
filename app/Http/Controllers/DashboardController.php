<?php

namespace App\Http\Controllers;

use App\Models\AgmaAttendance;
use App\Models\AgmaRegistration;
use App\Models\Member;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        $memberCounts = Cache::remember('dashboard.member_status_counts', 300, function (): array {
            $row = Member::query()
                ->selectRaw("
                    SUM(CASE WHEN membership_status = 'Active' THEN 1 ELSE 0 END) AS active_count,
                    SUM(CASE WHEN membership_status = 'Inactive' THEN 1 ELSE 0 END) AS inactive_count
                ")
                ->first();

            return [
                'active' => (int) ($row->active_count ?? 0),
                'inactive' => (int) ($row->inactive_count ?? 0),
            ];
        });

        $totalMembers = $memberCounts['active'];
        $inactiveMembers = $memberCounts['inactive'];

        $totalRegistrations = AgmaRegistration::query()->count();
        $totalPresent = AgmaAttendance::query()->count();

        $recentRegistrations = AgmaRegistration::query()
            ->select([
                'id',
                'membership_id',
                'account_number',
                'classification',
                'created_at',
            ])
            ->with('member:id,membership_id,firstname,middlename,lastname')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function (AgmaRegistration $registration): object {
                $member = $registration->member;
                $name = $member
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

                return (object) [
                    'id' => $registration->id,
                    'name' => $name !== '' ? $name : 'Unknown Member',
                    'account_number' => $registration->account_number ?: '—',
                    'classification' => $registration->classification,
                    'created_at' => $registration->created_at,
                ];
            });

        return view('dashboard', [
            'totalMembers' => $totalMembers,
            'inactiveMembers' => $inactiveMembers,
            'totalRegistrations' => $totalRegistrations,
            'totalPresent' => $totalPresent,
            'recentRegistrations' => $recentRegistrations,
        ]);
    }
}

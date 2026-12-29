<?php

namespace App\Livewire\Members;

use App\Models\Member;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layout.app')]
class MembersData extends Component
{
    use WithPagination;

    public $firstname = '';

    public $middlename = '';

    public $lastname = '';

    public $membership_status = '';

    public function updating($property): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $firstname = trim($this->firstname);
        $middlename = trim($this->middlename);
        $lastname = trim($this->lastname);
        $status = $this->membership_status;

        $columns = [
            'id',
            'firstname',
            'middlename',
            'lastname',
            'member_type',
            'membership_status',
        ];

        $hasFilters = $firstname !== '' || $middlename !== '' || $lastname !== '' || (string) $status !== '';

        if (! $hasFilters) {
            $perPage = 10;
            $page = $this->getPage();
            $total = Cache::remember('members.total_count', 300, fn (): int => Member::count());
            $items = Member::query()
                ->select($columns)
                ->orderBy('lastname')
                ->forPage($page, $perPage)
                ->get();

            $members = new LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $page,
                ['path' => LengthAwarePaginator::resolveCurrentPath()]
            );
        } else {
            $members = $this->buildFilteredQuery($columns, $firstname, $middlename, $lastname, $status, true)
                ->paginate(10);

            if ($members->total() === 0 && ($firstname !== '' || $lastname !== '')) {
                $members = $this->buildFilteredQuery($columns, $firstname, $middlename, $lastname, $status, false)
                    ->paginate(10);
            }
        }

        return view('livewire.members.index', [
            'title' => 'Members',
            'members' => $members,
        ]);
    }

    public function clearSearch(): void
    {
        $this->reset(['firstname', 'middlename', 'lastname']);
        $this->resetPage();
    }

    /**
     * Build the filtered member query, preferring prefix matches so MySQL B-tree indexes are used.
     *
     * @param  array<int, string>  $columns
     */
    private function buildFilteredQuery(
        array $columns,
        string $firstname,
        string $middlename,
        string $lastname,
        mixed $status,
        bool $prefixOnly
    ) {
        return Member::query()
            ->select($columns)
            ->when($firstname !== '', function ($query) use ($firstname, $prefixOnly): void {
                $pattern = $prefixOnly ? $firstname.'%' : '%'.$firstname.'%';
                $query->where('firstname', 'LIKE', $pattern);
            })
            ->when($middlename !== '', function ($query) use ($middlename, $prefixOnly): void {
                $pattern = $prefixOnly ? $middlename.'%' : '%'.$middlename.'%';
                $query->where('middlename', 'LIKE', $pattern);
            })
            ->when($lastname !== '', function ($query) use ($lastname, $prefixOnly): void {
                $pattern = $prefixOnly ? $lastname.'%' : '%'.$lastname.'%';
                $query->where('lastname', 'LIKE', $pattern);
            })
            ->when($status, function ($query) use ($status): void {
                $query->where('membership_status', $status);
            })
            ->orderBy('lastname');
    }
}

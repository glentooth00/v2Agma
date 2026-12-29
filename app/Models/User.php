<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'status', 'role', 'allowed_pages'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * All assignable application pages and their corresponding routes.
     *
     * @var array<string, array{label: string, route: ?string, group: string}>
     */
    public const AVAILABLE_PAGES = [
        'dashboard' => ['label' => 'Dashboard', 'route' => 'dashboard', 'group' => 'main'],
        'members' => ['label' => 'Members', 'route' => 'members.index', 'group' => 'main'],
        'agm_events' => ['label' => 'AGM Events', 'route' => null, 'group' => 'main'],
        'registrations' => ['label' => 'Registrations', 'route' => 'registrations.index', 'group' => 'main'],
        'attendance' => ['label' => 'Attendance', 'route' => null, 'group' => 'main'],
        'reports' => ['label' => 'Reports', 'route' => null, 'group' => 'management'],
        'manage_users' => ['label' => 'Manage Users', 'route' => 'users.index', 'group' => 'management'],
        'scanner_users' => ['label' => 'Scanner Users', 'route' => 'scanner-users.index', 'group' => 'management'],
        'system_settings' => ['label' => 'System Settings', 'route' => 'settings.index', 'group' => 'management'],
    ];

    /**
     * Determine if the user account is active and not removed.
     */
    public function isActive(): bool
    {
        return ! $this->trashed() && $this->status === 'active';
    }

    /**
     * Determine if the user is an administrator with unrestricted page access.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Determine if the user can access a given page key.
     */
    public function hasPageAccess(string $page): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $pages = $this->allowed_pages ?? [];

        return in_array($page, $pages, true);
    }

    /**
     * Return the first routable page name the user is allowed to visit.
     */
    public function firstAccessibleRoute(): ?string
    {
        foreach (self::AVAILABLE_PAGES as $key => $meta) {
            if ($meta['route'] !== null && $this->hasPageAccess($key)) {
                return $meta['route'];
            }
        }

        return null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'allowed_pages' => 'array',
        ];
    }
}

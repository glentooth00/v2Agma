<?php

namespace Tests\Feature;

use App\Livewire\Users\UsersManagement;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') === 'sqlite') {
            Artisan::call('migrate', [
                '--path' => 'database/migrations/0001_01_01_000000_create_users_table.php',
                '--force' => true,
            ]);

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_12_29_053705_add_status_and_soft_deletes_to_users_table.php',
                '--force' => true,
            ]);
        }
    }

    public function test_active_user_can_login_with_email(): void
    {
        $user = User::factory()->create([
            'email' => 'active-test@example.com',
            'password' => Hash::make('secret123'),
            'status' => 'active',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'active-test@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_disabled_user_cannot_login_and_sees_contact_admin_notice(): void
    {
        User::factory()->disabled()->create([
            'email' => 'disabled-test@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('login'))->followingRedirects()->post(route('login.store'), [
            'email' => 'disabled-test@example.com',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertSee('contact your administrator', false);
        $response->assertSee('disabled', false);
    }

    public function test_removed_user_cannot_login_and_sees_contact_admin_notice(): void
    {
        $user = User::factory()->create([
            'email' => 'removed-test@example.com',
            'password' => Hash::make('secret123'),
            'status' => 'active',
        ]);
        $user->delete();

        $response = $this->from(route('login'))->followingRedirects()->post(route('login.store'), [
            'email' => 'removed-test@example.com',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertSee('contact your administrator', false);
        $response->assertSee('removed', false);
    }

    public function test_disabled_user_with_active_session_is_logged_out_with_notice(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);

        $this->actingAs($user);

        $user->update(['status' => 'disabled']);

        $response = $this->followingRedirects()->get(route('dashboard'));

        $this->assertGuest();
        $response->assertSee('contact your administrator', false);
    }

    public function test_removed_user_with_active_session_is_logged_out_with_notice(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);

        $this->actingAs($user);

        $user->delete();

        $response = $this->followingRedirects()->get(route('dashboard'));

        $this->assertGuest();
        $response->assertSee('contact your administrator', false);
    }

    public function test_wrong_credentials_return_generic_validation_error(): void
    {
        User::factory()->create([
            'email' => 'wrong-pw-test@example.com',
            'password' => Hash::make('secret123'),
            'status' => 'active',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'wrong-pw-test@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_edit_disable_enable_remove_and_restore_users(): void
    {
        $admin = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin);

        // Page loads cleanly
        $this->get(route('users.index'))->assertOk();

        // Create user
        Livewire::test(UsersManagement::class)
            ->set('name', 'Jane Staff')
            ->set('email', 'jane-test@example.com')
            ->set('status', 'active')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('saveUser')
            ->assertHasNoErrors()
            ->assertDispatched('user-created');

        $jane = User::where('email', 'jane-test@example.com')->firstOrFail();
        $this->assertSame('active', $jane->status);

        // Disable via quick toggle
        Livewire::test(UsersManagement::class)
            ->call('toggleUserStatus', $jane->id);

        $this->assertSame('disabled', $jane->fresh()->status);

        // Enable via quick toggle
        Livewire::test(UsersManagement::class)
            ->call('toggleUserStatus', $jane->id);

        $this->assertSame('active', $jane->fresh()->status);

        // Edit user
        Livewire::test(UsersManagement::class)
            ->call('editUser', $jane->id)
            ->set('editName', 'Jane Updated')
            ->set('editStatus', 'disabled')
            ->call('updateUser')
            ->assertHasNoErrors();

        $this->assertSame('Jane Updated', $jane->fresh()->name);
        $this->assertSame('disabled', $jane->fresh()->status);

        // Remove (soft delete) user
        Livewire::test(UsersManagement::class)
            ->call('confirmDeleteUser', $jane->id)
            ->call('deleteUser');

        $this->assertSoftDeleted('users', ['id' => $jane->id]);

        // Restore user
        Livewire::test(UsersManagement::class)
            ->call('restoreUser', $jane->id);

        $this->assertNotSoftDeleted('users', ['id' => $jane->id]);
        $this->assertSame('active', $jane->fresh()->status);
    }

    public function test_admin_cannot_disable_or_remove_own_account(): void
    {
        $admin = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin);

        Livewire::test(UsersManagement::class)
            ->call('toggleUserStatus', $admin->id);

        $this->assertSame('active', $admin->fresh()->status);

        Livewire::test(UsersManagement::class)
            ->call('editUser', $admin->id)
            ->set('editStatus', 'disabled')
            ->call('updateUser')
            ->assertHasErrors('editStatus');

        $this->assertSame('active', $admin->fresh()->status);

        Livewire::test(UsersManagement::class)
            ->call('confirmDeleteUser', $admin->id);

        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }
}

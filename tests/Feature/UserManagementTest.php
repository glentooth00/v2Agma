<?php

namespace Tests\Feature;

use App\Livewire\Settings\SystemSettings;
use App\Livewire\Users\UsersManagement;
use App\Models\PasswordResetRequest;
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

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_12_29_072845_add_role_and_allowed_pages_to_users_table.php',
                '--force' => true,
            ]);

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_12_29_073420_create_password_reset_requests_table.php',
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
        $admin = User::factory()->admin()->create(['status' => 'active']);

        $this->actingAs($admin);

        // Page loads cleanly
        $this->get(route('users.index'))->assertOk();

        // Create user with restricted page access
        Livewire::test(UsersManagement::class)
            ->set('name', 'Jane Staff')
            ->set('email', 'jane-test@example.com')
            ->set('status', 'active')
            ->set('role', 'user')
            ->set('allowedPages', ['members', 'registrations'])
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('saveUser')
            ->assertHasNoErrors()
            ->assertDispatched('user-created');

        $jane = User::where('email', 'jane-test@example.com')->firstOrFail();
        $this->assertSame('active', $jane->status);
        $this->assertSame('user', $jane->role);
        $this->assertSame(['members', 'registrations'], $jane->allowed_pages);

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
        $admin = User::factory()->admin()->create(['status' => 'active']);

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
            ->call('editUser', $admin->id)
            ->set('editRole', 'user')
            ->set('editAllowedPages', ['dashboard'])
            ->call('updateUser')
            ->assertHasErrors('editRole');

        $this->assertSame('admin', $admin->fresh()->role);

        Livewire::test(UsersManagement::class)
            ->call('confirmDeleteUser', $admin->id);

        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }

    public function test_restricted_user_only_accesses_assigned_pages_and_redirects_to_first_allowed_page(): void
    {
        $staff = User::factory()->create([
            'email' => 'staff-access@example.com',
            'password' => Hash::make('secret123'),
            'status' => 'active',
            'role' => 'user',
            'allowed_pages' => ['registrations'],
        ]);

        // Login redirects to first accessible route (registrations) instead of dashboard
        $response = $this->post(route('login.store'), [
            'email' => 'staff-access@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('registrations.index'));
        $this->assertAuthenticatedAs($staff);

        // Allowed page works
        $this->get(route('registrations.index'))->assertOk();

        // Unauthorized pages return 403
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('members.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('scanner-users.index'))->assertForbidden();
    }

    public function test_user_with_no_assigned_pages_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'nopages@example.com',
            'password' => Hash::make('secret123'),
            'status' => 'active',
            'role' => 'user',
            'allowed_pages' => [],
        ]);

        $response = $this->from(route('login'))->followingRedirects()->post(route('login.store'), [
            'email' => 'nopages@example.com',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertSee('contact your administrator', false);
    }

    public function test_admin_has_access_to_all_pages(): void
    {
        $admin = User::factory()->admin()->create(['status' => 'active']);

        $this->actingAs($admin);

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('members.index'))->assertOk();
        $this->get(route('registrations.index'))->assertOk();
        $this->get(route('users.index'))->assertOk();
        $this->get(route('scanner-users.index'))->assertOk();
    }

    public function test_creating_non_admin_user_requires_at_least_one_page(): void
    {
        $admin = User::factory()->admin()->create(['status' => 'active']);

        $this->actingAs($admin);

        Livewire::test(UsersManagement::class)
            ->set('name', 'No Page User')
            ->set('email', 'nopage-create@example.com')
            ->set('role', 'user')
            ->set('allowedPages', [])
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('saveUser')
            ->assertHasErrors('allowedPages');
    }

    public function test_user_with_settings_access_can_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old-settings@example.com',
            'password' => Hash::make('oldpass123'),
            'status' => 'active',
            'role' => 'user',
            'allowed_pages' => ['system_settings'],
        ]);

        $this->actingAs($user);

        $this->get(route('settings.index'))->assertOk();

        // Update name and email
        Livewire::test(SystemSettings::class)
            ->set('name', 'New Name')
            ->set('email', 'new-settings@example.com')
            ->call('updateProfile')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new-settings@example.com', $user->email);

        // Wrong current password rejected
        Livewire::test(SystemSettings::class)
            ->set('current_password', 'wrongpass')
            ->set('password', 'newpass123')
            ->set('password_confirmation', 'newpass123')
            ->call('updatePassword')
            ->assertHasErrors('current_password');

        // Correct current password updates password
        Livewire::test(SystemSettings::class)
            ->set('current_password', 'oldpass123')
            ->set('password', 'newpass123')
            ->set('password_confirmation', 'newpass123')
            ->call('updatePassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_user_can_request_password_reset_and_admin_can_fulfill_or_dismiss(): void
    {
        $admin = User::factory()->admin()->create(['status' => 'active']);
        $user = User::factory()->create([
            'email' => 'forgot-user@example.com',
            'password' => Hash::make('initialpass'),
            'status' => 'active',
            'role' => 'user',
            'allowed_pages' => ['dashboard'],
        ]);

        // Forgot password page loads
        $this->get(route('password.request'))->assertOk();

        // Submit request
        $response = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.request.store'), [
                'email' => 'forgot-user@example.com',
                'reason' => 'Forgot my password',
            ]);

        $response->assertSee('sent to the administrators', false);

        $resetRequest = PasswordResetRequest::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('pending', $resetRequest->status);

        // Duplicate submission does not create a second pending request
        $this->post(route('password.request.store'), [
            'email' => 'forgot-user@example.com',
        ]);
        $this->assertSame(1, PasswordResetRequest::where('user_id', $user->id)->where('status', 'pending')->count());

        // Admin fulfills request
        $this->actingAs($admin);

        Livewire::test(UsersManagement::class)
            ->assertSee('forgot-user@example.com')
            ->call('openResetPasswordModal', $resetRequest->id)
            ->set('resetNewPassword', 'resetpass123')
            ->set('resetNewPassword_confirmation', 'resetpass123')
            ->call('fulfillResetRequest')
            ->assertHasNoErrors();

        $this->assertSame('completed', $resetRequest->fresh()->status);
        $this->assertSame($admin->id, $resetRequest->fresh()->handled_by);
        $this->assertTrue(Hash::check('resetpass123', $user->fresh()->password));

        // Dismiss flow
        $dismissReq = PasswordResetRequest::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'status' => 'pending',
        ]);

        Livewire::test(UsersManagement::class)
            ->call('dismissResetRequest', $dismissReq->id);

        $this->assertSame('dismissed', $dismissReq->fresh()->status);
    }

    public function test_disabled_user_cannot_submit_password_reset_request(): void
    {
        $user = User::factory()->disabled()->create([
            'email' => 'disabled-forgot@example.com',
        ]);

        $response = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.request.store'), [
                'email' => 'disabled-forgot@example.com',
            ]);

        $response->assertSee('contact your administrator', false);
        $this->assertSame(0, PasswordResetRequest::where('user_id', $user->id)->count());
    }
}

<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserHasPageAccess;
use App\Http\Middleware\EnsureUserIsActive;
use App\Livewire\Attendance\AttendanceIndex;
use App\Livewire\Attendance\RegistrationDetails;
use App\Livewire\Members\MemberProfile;
use App\Livewire\Members\MembersData;
use App\Livewire\Registration\MemberRegistration;
use App\Livewire\Scanner\ScannerUsers;
use App\Livewire\Settings\SystemSettings;
use App\Livewire\Users\UsersManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/forgot-password', [PasswordResetRequestController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetRequestController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.request.store');
});

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware(EnsureUserHasPageAccess::class.':dashboard')
        ->name('dashboard');

    Route::get('/members', MembersData::class)
        ->middleware(EnsureUserHasPageAccess::class.':members')
        ->name('members.index');

    Route::get('/members/{member}', MemberProfile::class)
        ->whereNumber('member')
        ->middleware(EnsureUserHasPageAccess::class.':members')
        ->name('members.show');

    Route::get('/registrations', AttendanceIndex::class)
        ->middleware(EnsureUserHasPageAccess::class.':registrations')
        ->name('registrations.index');

    Route::get('/registrations/{registration}', RegistrationDetails::class)
        ->whereNumber('registration')
        ->middleware(EnsureUserHasPageAccess::class.':registrations')
        ->name('registrations.show');

    Route::get('/users', UsersManagement::class)
        ->middleware(EnsureUserHasPageAccess::class.':manage_users')
        ->name('users.index');

    Route::get('/scanner-users', ScannerUsers::class)
        ->middleware(EnsureUserHasPageAccess::class.':scanner_users')
        ->name('scanner-users.index');

    Route::get('/settings', SystemSettings::class)
        ->middleware(EnsureUserHasPageAccess::class.':system_settings')
        ->name('settings.index');

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});

Route::get('/agma-registration', MemberRegistration::class)
    ->name('registration.index');

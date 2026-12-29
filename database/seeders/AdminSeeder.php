<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('AGMA_ADMIN_EMAIL', 'admin@agmaone.local')],
            [
                'name' => 'AGMA Administrator',
                'password' => Hash::make(
                    env('AGMA_ADMIN_PASSWORD', 'ChangeMe123!')
                ),
                'status' => 'active',
                'role' => 'admin',
                'allowed_pages' => null,
            ]
        );
    }
}

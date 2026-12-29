<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['admin', 'user'])
                ->default('user')
                ->after('status')
                ->index();

            $table->json('allowed_pages')
                ->nullable()
                ->after('role');
        });

        // Promote existing accounts so current administrators retain full access.
        DB::table('users')->update([
            'role' => 'admin',
            'allowed_pages' => null,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'allowed_pages']);
        });
    }
};

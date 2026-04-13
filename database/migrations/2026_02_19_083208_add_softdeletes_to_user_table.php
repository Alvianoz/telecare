<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the soft-delete column to the users table.
 *
 * Run this if you already migrated and have existing data:
 *   php artisan migrate
 *
 * For fresh installs, this is already included in
 * 2024_01_01_000001_create_users_table.php — you don't need both.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Only add if the column doesn't already exist (safe to re-run)
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }

            // Also add the extra profile columns if they're missing
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('password');
            }

            if (! Schema::hasColumn('users', 'dob')) {
                $table->date('dob')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('dob');
            }

            if (! Schema::hasColumn('users', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('avatar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumnIfExists('phone');
            $table->dropColumnIfExists('dob');
            $table->dropColumnIfExists('avatar');
            $table->dropColumnIfExists('notification_preferences');
        });
    }
};
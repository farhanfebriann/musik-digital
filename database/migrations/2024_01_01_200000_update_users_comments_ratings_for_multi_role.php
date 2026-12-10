<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Users table updates
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->string('stage_name', 100)->nullable()->after('username');
            $table->string('avatar')->nullable()->after('email');
        });

        // Modify role column to support pengunjung, musisi, admin, musician
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(30) NOT NULL DEFAULT 'pengunjung'");

        // Backfill existing users with usernames
        $existingUsers = DB::table('users')->get();
        foreach ($existingUsers as $u) {
            $base = Str::slug(explode('@', $u->email)[0], '_');
            $username = $base;
            $counter = 1;
            while (DB::table('users')->where('username', $username)->where('id', '!=', $u->id)->exists()) {
                $username = $base . $counter++;
            }
            $newRole = ($u->role === 'musician') ? 'musisi' : $u->role;
            DB::table('users')->where('id', $u->id)->update([
                'username'   => $username,
                'role'       => $newRole,
                'stage_name' => ($newRole === 'musisi') ? $u->name : null,
            ]);
        }

        // 2. Comments table updates
        Schema::table('comments', function (Blueprint $table) {
            $table->string('guest_name', 100)->nullable()->after('user_id');
        });
        DB::statement("ALTER TABLE comments MODIFY COLUMN user_id BIGINT UNSIGNED NULL");

        // 3. Ratings table updates
        // Drop unique constraint and foreign key temporarily to allow null user_id
        DB::statement("ALTER TABLE ratings DROP FOREIGN KEY ratings_user_id_foreign");
        DB::statement("ALTER TABLE ratings DROP INDEX ratings_user_id_song_id_unique");
        DB::statement("ALTER TABLE ratings MODIFY COLUMN user_id BIGINT UNSIGNED NULL");

        Schema::table('ratings', function (Blueprint $table) {
            $table->string('guest_identifier', 100)->nullable()->after('user_id');
            $table->string('guest_name', 100)->nullable()->after('guest_identifier');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['guest_identifier', 'song_id']);
        });
    }

    public function down(): void
    {
        // Down migration
        Schema::table('ratings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['guest_identifier', 'song_id']);
            $table->dropColumn(['guest_identifier', 'guest_name']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('guest_name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'stage_name', 'avatar']);
        });
    }
};

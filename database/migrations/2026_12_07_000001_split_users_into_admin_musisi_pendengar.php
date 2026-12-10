<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            // 1. Create `admin` table
            if (!Schema::hasTable('admin')) {
                Schema::create('admin', function (Blueprint $table) {
                    $table->id('admin_id');
                    $table->string('name');
                    $table->string('username', 50)->nullable()->unique();
                    $table->string('email')->unique();
                    $table->string('avatar')->nullable();
                    $table->timestamp('email_verified_at')->nullable();
                    $table->string('password');
                    $table->rememberToken();
                    $table->timestamps();
                });
            }

            // 2. Create `musisi` table (merging musician_profiles)
            if (!Schema::hasTable('musisi')) {
                Schema::create('musisi', function (Blueprint $table) {
                    $table->id('musisi_id');
                    $table->string('name');
                    $table->string('stage_name', 100)->nullable();
                    $table->string('username', 50)->nullable()->unique();
                    $table->string('email')->unique();
                    $table->text('bio')->nullable();
                    $table->string('contact_number', 50)->nullable();
                    $table->text('social_links')->nullable();
                    $table->string('location')->nullable();
                    $table->string('avatar')->nullable();
                    $table->timestamp('email_verified_at')->nullable();
                    $table->string('password');
                    $table->rememberToken();
                    $table->timestamps();
                });
            }

            // 3. Migrate data from `pendengar` (old users table) & `musician_profiles`
            $adminIdMap = [];
            $musisiIdMapByUser = [];
            $musisiIdMapByProfile = [];

            $oldUsers = DB::table('pendengar')->get();
            foreach ($oldUsers as $u) {
                if ($u->role === 'admin') {
                    $newAdminId = DB::table('admin')->insertGetId([
                        'name' => $u->name,
                        'username' => $u->username,
                        'email' => $u->email,
                        'avatar' => $u->avatar,
                        'email_verified_at' => $u->email_verified_at,
                        'password' => $u->password,
                        'remember_token' => $u->remember_token,
                        'created_at' => $u->created_at,
                        'updated_at' => $u->updated_at,
                    ]);
                    $adminIdMap[$u->pengguna_id] = $newAdminId;
                } elseif (in_array($u->role, ['musisi', 'musician'], true)) {
                    $profile = Schema::hasTable('musician_profiles')
                        ? DB::table('musician_profiles')->where('pengguna_id', $u->pengguna_id)->first()
                        : null;

                    $newMusisiId = DB::table('musisi')->insertGetId([
                        'name' => $u->name,
                        'stage_name' => $profile?->stage_name ?: ($u->stage_name ?: $u->name),
                        'username' => $u->username,
                        'email' => $u->email,
                        'bio' => $profile?->bio,
                        'contact_number' => $profile?->contact_number,
                        'social_links' => $profile?->social_links,
                        'location' => $profile?->location,
                        'avatar' => $profile?->avatar ?: $u->avatar,
                        'email_verified_at' => $u->email_verified_at,
                        'password' => $u->password,
                        'remember_token' => $u->remember_token,
                        'created_at' => $u->created_at,
                        'updated_at' => $u->updated_at,
                    ]);
                    $musisiIdMapByUser[$u->pengguna_id] = $newMusisiId;
                    if ($profile) {
                        $musisiIdMapByProfile[$profile->musician_profile_id] = $newMusisiId;
                    }
                }
            }

            // Ensure any remaining musician_profiles also map
            if (Schema::hasTable('musician_profiles')) {
                foreach (DB::table('musician_profiles')->get() as $mp) {
                    if (!isset($musisiIdMapByProfile[$mp->musician_profile_id]) && isset($musisiIdMapByUser[$mp->pengguna_id])) {
                        $musisiIdMapByProfile[$mp->musician_profile_id] = $musisiIdMapByUser[$mp->pengguna_id];
                    }
                }
            }

            // 4. Clean up `pendengar` table so it only holds listeners (`pengunjung`)
            DB::table('pendengar')->whereNotIn('role', ['pengunjung'])->delete();

            if (Schema::hasColumn('pendengar', 'pengguna_id') && !Schema::hasColumn('pendengar', 'pendengar_id')) {
                DB::statement('ALTER TABLE `pendengar` CHANGE `pengguna_id` `pendengar_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            Schema::table('pendengar', function (Blueprint $table) {
                $dropCols = array_values(array_filter([
                    Schema::hasColumn('pendengar', 'stage_name') ? 'stage_name' : null,
                    Schema::hasColumn('pendengar', 'role') ? 'role' : null,
                ]));
                if (!empty($dropCols)) {
                    $table->dropColumn($dropCols);
                }
            });

            // 5. Update `songs`: musician_profile_id -> musisi_id
            $this->dropForeignKeysForTable('songs');
            if (Schema::hasColumn('songs', 'musician_profile_id') && !Schema::hasColumn('songs', 'musisi_id')) {
                DB::statement('ALTER TABLE `songs` CHANGE `musician_profile_id` `musisi_id` BIGINT UNSIGNED NOT NULL');
                foreach ($musisiIdMapByProfile as $oldProfileId => $newMusisiId) {
                    DB::table('songs')->where('musisi_id', $oldProfileId)->update(['musisi_id' => $newMusisiId]);
                }
            }
            $this->dropIndexIfExists('songs', 'songs_musician_profile_id_index');
            Schema::table('songs', function (Blueprint $table) {
                $table->index('musisi_id');
                $table->foreign('musisi_id')->references('musisi_id')->on('musisi')->cascadeOnDelete();
            });

            // 6. Update `license_transactions`: musician_profile_id -> musisi_id, pengguna_id -> admin_id
            $this->dropForeignKeysForTable('license_transactions');
            if (Schema::hasColumn('license_transactions', 'musician_profile_id') && !Schema::hasColumn('license_transactions', 'musisi_id')) {
                DB::statement('ALTER TABLE `license_transactions` CHANGE `musician_profile_id` `musisi_id` BIGINT UNSIGNED NOT NULL');
                foreach ($musisiIdMapByProfile as $oldProfileId => $newMusisiId) {
                    DB::table('license_transactions')->where('musisi_id', $oldProfileId)->update(['musisi_id' => $newMusisiId]);
                }
            }
            if (Schema::hasColumn('license_transactions', 'pengguna_id') && !Schema::hasColumn('license_transactions', 'admin_id')) {
                DB::statement('ALTER TABLE `license_transactions` CHANGE `pengguna_id` `admin_id` BIGINT UNSIGNED NULL');
                foreach ($adminIdMap as $oldUserId => $newAdminId) {
                    DB::table('license_transactions')->where('admin_id', $oldUserId)->update(['admin_id' => $newAdminId]);
                }
            }
            $this->dropIndexIfExists('license_transactions', 'license_transactions_musician_profile_id_index');
            $this->dropIndexIfExists('license_transactions', 'license_transactions_pengguna_id_index');
            Schema::table('license_transactions', function (Blueprint $table) {
                $table->index('musisi_id');
                $table->index('admin_id');
                $table->foreign('musisi_id')->references('musisi_id')->on('musisi')->cascadeOnDelete();
                $table->foreign('admin_id')->references('admin_id')->on('admin')->nullOnDelete();
            });

            // 7. Update `ratings`: remove guest ratings pendengar_id
            $this->dropForeignKeysForTable('ratings');
            $this->dropIndexIfExists('ratings', 'ratings_guest_identifier_song_id_index');
            DB::table('ratings')->whereNull('pengguna_id')->delete();
            DB::table('ratings')->whereNotIn('pengguna_id', DB::table('pendengar')->pluck('pendengar_id'))->delete();

            if (Schema::hasColumn('ratings', 'pengguna_id') && !Schema::hasColumn('ratings', 'pendengar_id')) {
                DB::statement('ALTER TABLE `ratings` CHANGE `pengguna_id` `pendengar_id` BIGINT UNSIGNED NOT NULL');
            }
            Schema::table('ratings', function (Blueprint $table) {
                $dropCols = array_values(array_filter([
                    Schema::hasColumn('ratings', 'guest_identifier') ? 'guest_identifier' : null,
                    Schema::hasColumn('ratings', 'guest_name') ? 'guest_name' : null,
                ]));
                if (!empty($dropCols)) {
                    $table->dropColumn($dropCols);
                }
                $table->foreign('pendengar_id')->references('pendengar_id')->on('pendengar')->cascadeOnDelete();
            });

            // 8. Update `comments`: remove guest comments & guest_name, pengguna_id -> pendengar_id
            $this->dropForeignKeysForTable('comments');
            DB::table('comments')->whereNull('pengguna_id')->delete();
            DB::table('comments')->whereNotIn('pengguna_id', DB::table('pendengar')->pluck('pendengar_id'))->delete();

            if (Schema::hasColumn('comments', 'pengguna_id') && !Schema::hasColumn('comments', 'pendengar_id')) {
                DB::statement('ALTER TABLE `comments` CHANGE `pengguna_id` `pendengar_id` BIGINT UNSIGNED NOT NULL');
            }
            Schema::table('comments', function (Blueprint $table) {
                if (Schema::hasColumn('comments', 'guest_name')) {
                    $table->dropColumn('guest_name');
                }
                $table->foreign('pendengar_id')->references('pendengar_id')->on('pendengar')->cascadeOnDelete();
            });

            // 9. Drop `musician_profiles`
            Schema::dropIfExists('musician_profiles');
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    public function down(): void
    {
        // Forward-only structural refactor
    }

    private function dropForeignKeysForTable(string $table): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        $dbName = DB::getDatabaseName();
        $fks = DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$dbName, $table]
        );
        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $dbName = DB::getDatabaseName();
        $exists = DB::select(
            "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1",
            [$dbName, $table, $indexName]
        );
        if (!empty($exists)) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
};

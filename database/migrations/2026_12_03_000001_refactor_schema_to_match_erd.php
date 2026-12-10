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
            // 1. Rename users -> pendengar and id -> pengguna_id
            if (Schema::hasTable('users') && !Schema::hasTable('pendengar')) {
                Schema::rename('users', 'pendengar');
            }
            if (Schema::hasColumn('pendengar', 'id') && !Schema::hasColumn('pendengar', 'pengguna_id')) {
                DB::statement('ALTER TABLE `pendengar` CHANGE `id` `pengguna_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }

            // 2. Refactor musician_profiles
            $this->dropForeignKeysForTable('musician_profiles');
            if (Schema::hasColumn('musician_profiles', 'id') && !Schema::hasColumn('musician_profiles', 'musician_profile_id')) {
                DB::statement('ALTER TABLE `musician_profiles` CHANGE `id` `musician_profile_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            if (Schema::hasColumn('musician_profiles', 'user_id') && !Schema::hasColumn('musician_profiles', 'pengguna_id')) {
                DB::statement('ALTER TABLE `musician_profiles` CHANGE `user_id` `pengguna_id` BIGINT UNSIGNED NOT NULL');
            }

            Schema::table('musician_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('musician_profiles', 'stage_name')) {
                    $table->string('stage_name', 100)->nullable()->after('pengguna_id');
                }
                if (!Schema::hasColumn('musician_profiles', 'contact_number')) {
                    $table->string('contact_number', 50)->nullable()->after('bio');
                }
                if (!Schema::hasColumn('musician_profiles', 'social_links')) {
                    $table->text('social_links')->nullable()->after('contact_number');
                }
            });

            // Backfill stage_name & social_links from pendengar and old columns
            DB::statement("
                UPDATE `musician_profiles` mp
                JOIN `pendengar` p ON p.pengguna_id = mp.pengguna_id
                SET mp.stage_name = COALESCE(NULLIF(mp.stage_name, ''), NULLIF(p.stage_name, ''), p.name)
            ");

            if (Schema::hasColumn('musician_profiles', 'website')) {
                $profiles = DB::table('musician_profiles')->get();
                foreach ($profiles as $prof) {
                    $links = array_filter([
                        'website' => $prof->website ?? null,
                        'instagram' => $prof->social_instagram ?? null,
                        'youtube' => $prof->social_youtube ?? null,
                        'spotify' => $prof->social_spotify ?? null,
                    ], fn($v) => !empty($v));

                    if (!empty($links)) {
                        DB::table('musician_profiles')
                            ->where('musician_profile_id', $prof->musician_profile_id)
                            ->update(['social_links' => json_encode($links, JSON_UNESCAPED_SLASHES)]);
                    }
                }

                Schema::table('musician_profiles', function (Blueprint $table) {
                    $dropCols = array_values(array_filter([
                        Schema::hasColumn('musician_profiles', 'website') ? 'website' : null,
                        Schema::hasColumn('musician_profiles', 'social_instagram') ? 'social_instagram' : null,
                        Schema::hasColumn('musician_profiles', 'social_youtube') ? 'social_youtube' : null,
                        Schema::hasColumn('musician_profiles', 'social_spotify') ? 'social_spotify' : null,
                        Schema::hasColumn('musician_profiles', 'play_count') ? 'play_count' : null,
                    ]));
                    if (!empty($dropCols)) {
                        $table->dropColumn($dropCols);
                    }
                });
            }

            // Ensure every song / license_transaction musician has a musician_profile row
            if (Schema::hasColumn('songs', 'musician_id')) {
                $missingMusicianIds = DB::table('songs')
                    ->leftJoin('musician_profiles', 'musician_profiles.pengguna_id', '=', 'songs.musician_id')
                    ->whereNull('musician_profiles.musician_profile_id')
                    ->distinct()
                    ->pluck('songs.musician_id');

                foreach ($missingMusicianIds as $uid) {
                    $u = DB::table('pendengar')->where('pengguna_id', $uid)->first();
                    if ($u) {
                        DB::table('musician_profiles')->insert([
                            'pengguna_id' => $uid,
                            'stage_name' => $u->stage_name ?: $u->name,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // 3. Refactor songs
            $this->dropForeignKeysForTable('songs');
            if (Schema::hasColumn('songs', 'id') && !Schema::hasColumn('songs', 'song_id')) {
                DB::statement('ALTER TABLE `songs` CHANGE `id` `song_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            if (!Schema::hasColumn('songs', 'musician_profile_id')) {
                Schema::table('songs', function (Blueprint $table) {
                    $table->unsignedBigInteger('musician_profile_id')->nullable()->after('song_id');
                });
            }
            if (Schema::hasColumn('songs', 'musician_id')) {
                DB::statement('
                    UPDATE `songs` s
                    JOIN `musician_profiles` mp ON mp.pengguna_id = s.musician_id
                    SET s.musician_profile_id = mp.musician_profile_id
                ');
                $this->dropIndexIfExists('songs', 'songs_musician_id_index');
                Schema::table('songs', function (Blueprint $table) {
                    $table->dropColumn('musician_id');
                });
            }
            DB::statement('ALTER TABLE `songs` MODIFY `musician_profile_id` BIGINT UNSIGNED NOT NULL');

            if (!Schema::hasColumn('songs', 'release_year')) {
                Schema::table('songs', function (Blueprint $table) {
                    $table->integer('release_year')->nullable()->after('genre');
                });
                DB::statement('UPDATE `songs` SET `release_year` = YEAR(COALESCE(created_at, NOW())) WHERE `release_year` IS NULL');
            }

            if (Schema::hasColumn('songs', 'play_count') && !Schema::hasColumn('songs', 'plays_count')) {
                DB::statement('ALTER TABLE `songs` CHANGE `play_count` `plays_count` BIGINT NOT NULL DEFAULT 0');
            }
            if (Schema::hasColumn('songs', 'status') && !Schema::hasColumn('songs', 'song_status')) {
                $this->dropIndexIfExists('songs', 'songs_status_index');
                DB::statement("ALTER TABLE `songs` CHANGE `status` `song_status` ENUM('draft','pending_review','under_review','approved','published','rejected','revision_required') NOT NULL DEFAULT 'draft'");
            }

            // 4. Refactor ratings
            $this->dropForeignKeysForTable('ratings');
            if (Schema::hasColumn('ratings', 'id') && !Schema::hasColumn('ratings', 'rating_id')) {
                DB::statement('ALTER TABLE `ratings` CHANGE `id` `rating_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            if (Schema::hasColumn('ratings', 'user_id') && !Schema::hasColumn('ratings', 'pengguna_id')) {
                DB::statement('ALTER TABLE `ratings` CHANGE `user_id` `pengguna_id` BIGINT UNSIGNED NULL');
            }

            // 5. Refactor comments
            $this->dropForeignKeysForTable('comments');
            if (Schema::hasColumn('comments', 'id') && !Schema::hasColumn('comments', 'comment_id')) {
                DB::statement('ALTER TABLE `comments` CHANGE `id` `comment_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            if (Schema::hasColumn('comments', 'user_id') && !Schema::hasColumn('comments', 'pengguna_id')) {
                DB::statement('ALTER TABLE `comments` CHANGE `user_id` `pengguna_id` BIGINT UNSIGNED NULL');
            }
            if (Schema::hasColumn('comments', 'body') && !Schema::hasColumn('comments', 'content')) {
                DB::statement('ALTER TABLE `comments` CHANGE `body` `content` TEXT NOT NULL');
            }

            // 6. Refactor license_transactions (and merge publication_certificates & song_reviews)
            $this->dropForeignKeysForTable('license_transactions');
            if (Schema::hasColumn('license_transactions', 'id') && !Schema::hasColumn('license_transactions', 'license_id')) {
                DB::statement('ALTER TABLE `license_transactions` CHANGE `id` `license_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            if (!Schema::hasColumn('license_transactions', 'musician_profile_id')) {
                Schema::table('license_transactions', function (Blueprint $table) {
                    $table->unsignedBigInteger('musician_profile_id')->nullable()->after('license_id');
                });
            }
            if (Schema::hasColumn('license_transactions', 'musician_id')) {
                DB::statement('
                    UPDATE `license_transactions` lt
                    JOIN `musician_profiles` mp ON mp.pengguna_id = lt.musician_id
                    SET lt.musician_profile_id = mp.musician_profile_id
                ');
                $this->dropIndexIfExists('license_transactions', 'license_transactions_musician_id_index');
                Schema::table('license_transactions', function (Blueprint $table) {
                    $table->dropColumn('musician_id');
                });
            }
            DB::statement('ALTER TABLE `license_transactions` MODIFY `musician_profile_id` BIGINT UNSIGNED NOT NULL');

            if (Schema::hasColumn('license_transactions', 'submission_type') && !Schema::hasColumn('license_transactions', 'agreement_type')) {
                DB::statement("ALTER TABLE `license_transactions` CHANGE `submission_type` `agreement_type` VARCHAR(255) NOT NULL DEFAULT 'publication_license'");
            }
            if (Schema::hasColumn('license_transactions', 'status') && !Schema::hasColumn('license_transactions', 'license_status')) {
                $this->dropIndexIfExists('license_transactions', 'license_transactions_status_index');
                DB::statement("ALTER TABLE `license_transactions` CHANGE `status` `license_status` ENUM('submitted','under_review','approved','rejected','revision_required') NOT NULL DEFAULT 'submitted'");
            }
            if (Schema::hasColumn('license_transactions', 'reviewed_by') && !Schema::hasColumn('license_transactions', 'pengguna_id')) {
                DB::statement('ALTER TABLE `license_transactions` CHANGE `reviewed_by` `pengguna_id` BIGINT UNSIGNED NULL');
            }

            Schema::table('license_transactions', function (Blueprint $table) {
                if (!Schema::hasColumn('license_transactions', 'agreed_at')) {
                    $table->timestamp('agreed_at')->nullable()->after('license_status');
                }
                if (!Schema::hasColumn('license_transactions', 'issued_at')) {
                    $table->timestamp('issued_at')->nullable()->after('reviewed_at');
                }
                if (!Schema::hasColumn('license_transactions', 'certificate_number')) {
                    $table->string('certificate_number')->nullable()->unique()->after('issued_at');
                }
                if (!Schema::hasColumn('license_transactions', 'certificate_pdf_path')) {
                    $table->string('certificate_pdf_path')->nullable()->after('certificate_number');
                }
            });

            DB::statement('UPDATE `license_transactions` SET `agreed_at` = `created_at` WHERE `agreed_at` IS NULL');

            // Merge publication_certificates data
            if (Schema::hasTable('publication_certificates')) {
                DB::statement('
                    UPDATE `license_transactions` lt
                    JOIN `publication_certificates` pc ON pc.transaction_id = lt.license_id
                    SET lt.certificate_number = pc.certificate_number,
                        lt.certificate_pdf_path = pc.pdf_path,
                        lt.issued_at = pc.issued_at,
                        lt.pengguna_id = COALESCE(lt.pengguna_id, pc.issued_by)
                ');
            }

            // Merge latest song_reviews notes/timestamps
            if (Schema::hasTable('song_reviews')) {
                DB::statement('
                    UPDATE `license_transactions` lt
                    JOIN (
                        SELECT sr1.* FROM `song_reviews` sr1
                        INNER JOIN (
                            SELECT `transaction_id`, MAX(`id`) AS `max_id`
                            FROM `song_reviews`
                            WHERE `transaction_id` IS NOT NULL
                            GROUP BY `transaction_id`
                        ) sr2 ON sr1.`id` = sr2.`max_id`
                    ) sr ON sr.`transaction_id` = lt.`license_id`
                    SET lt.`admin_notes` = COALESCE(lt.`admin_notes`, sr.`notes`),
                        lt.`reviewed_at` = COALESCE(lt.`reviewed_at`, sr.`decision_at`),
                        lt.`pengguna_id` = COALESCE(lt.`pengguna_id`, sr.`admin_id`)
                ');
            }

            // 7. Re-create clean Foreign Keys and Indexes matching ERD
            Schema::table('musician_profiles', function (Blueprint $table) {
                $table->foreign('pengguna_id')->references('pengguna_id')->on('pendengar')->cascadeOnDelete();
            });

            Schema::table('songs', function (Blueprint $table) {
                $table->index('musician_profile_id');
                $table->index('song_status');
                $table->foreign('musician_profile_id')->references('musician_profile_id')->on('musician_profiles')->cascadeOnDelete();
            });

            Schema::table('ratings', function (Blueprint $table) {
                $table->foreign('song_id')->references('song_id')->on('songs')->cascadeOnDelete();
                $table->foreign('pengguna_id')->references('pengguna_id')->on('pendengar')->nullOnDelete();
            });

            Schema::table('comments', function (Blueprint $table) {
                $table->foreign('song_id')->references('song_id')->on('songs')->cascadeOnDelete();
                $table->foreign('pengguna_id')->references('pengguna_id')->on('pendengar')->nullOnDelete();
            });

            Schema::table('license_transactions', function (Blueprint $table) {
                $table->index('musician_profile_id');
                $table->index('license_status');
                $table->foreign('musician_profile_id')->references('musician_profile_id')->on('musician_profiles')->cascadeOnDelete();
                $table->foreign('song_id')->references('song_id')->on('songs')->cascadeOnDelete();
                $table->foreign('pengguna_id')->references('pengguna_id')->on('pendengar')->nullOnDelete();
            });

            // 8. Drop merged & unused Laravel system tables (keep migrations & sessions)
            Schema::dropIfExists('publication_certificates');
            Schema::dropIfExists('song_reviews');
            Schema::dropIfExists('cache');
            Schema::dropIfExists('cache_locks');
            Schema::dropIfExists('jobs');
            Schema::dropIfExists('job_batches');
            Schema::dropIfExists('failed_jobs');
            Schema::dropIfExists('password_reset_tokens');
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    public function down(): void
    {
        // Forward-only structural alignment with ERD; restore from backup if rollback needed.
    }

    private function dropForeignKeysForTable(string $tableName): void
    {
        $dbName = DB::getDatabaseName();
        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = ?
              AND TABLE_NAME = ?
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$dbName, $tableName]);

        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `{$tableName}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }
    }

    private function dropIndexIfExists(string $tableName, string $indexName): void
    {
        $dbName = DB::getDatabaseName();
        $exists = DB::select("
            SELECT 1
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME = ?
              AND INDEX_NAME = ?
            LIMIT 1
        ", [$dbName, $tableName, $indexName]);

        if (!empty($exists)) {
            DB::statement("ALTER TABLE `{$tableName}` DROP INDEX `{$indexName}`");
        }
    }
};

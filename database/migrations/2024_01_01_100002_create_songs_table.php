<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('musician_id');
            $table->foreign('musician_id')->references('id')->on('users')->cascadeOnDelete();
            $table->string('title', 255);
            $table->string('slug')->unique();
            $table->string('genre', 100);
            $table->text('description')->nullable();
            $table->string('artist_name', 255);
            $table->string('audio_path')->nullable();
            $table->string('cover_path')->nullable();
            $table->integer('duration')->nullable()->comment('In seconds');
            $table->enum('status', [
                'draft',
                'pending_review',
                'under_review',
                'approved',
                'published',
                'rejected',
                'revision_required',
            ])->default('draft');
            $table->string('license_type')->nullable();
            $table->boolean('ownership_declaration')->default(false);
            $table->boolean('terms_accepted')->default(false);
            $table->text('copyright_info')->nullable();
            $table->bigInteger('play_count')->default(0);
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->timestamps();

            $table->index('musician_id');
            $table->index('status');
            $table->index('genre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};

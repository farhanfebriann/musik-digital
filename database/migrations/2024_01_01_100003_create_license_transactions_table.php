<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('license_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique();
            $table->unsignedBigInteger('musician_id');
            $table->foreign('musician_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unsignedBigInteger('song_id');
            $table->foreign('song_id')->references('id')->on('songs')->cascadeOnDelete();
            $table->string('submission_type')->default('publication_license');
            $table->enum('status', [
                'submitted',
                'under_review',
                'approved',
                'rejected',
                'revision_required',
            ])->default('submitted');
            $table->text('admin_notes')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->foreign('reviewed_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('musician_id');
            $table->index('song_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_transactions');
    }
};

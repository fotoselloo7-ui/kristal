<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_redirects', function (Blueprint $table): void {
            $table->id();
            $table->string('source', 190)->unique();
            $table->string('destination', 190);
            $table->timestamps();
        });

        Schema::create('media_assets', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 125);
            $table->string('file_path');
            $table->string('alt_text', 180)->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event', 20);
            $table->string('subject_type', 60);
            $table->unsignedBigInteger('subject_id');
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('site_redirects');
    }
};

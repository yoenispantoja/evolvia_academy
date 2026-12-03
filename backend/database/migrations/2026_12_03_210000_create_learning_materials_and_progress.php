<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('materials')) {
            Schema::create('materials', function (Blueprint $t): void {
                $t->id();
                $t->string('name');
                $t->string('kind');
                $t->string('path');
                $t->string('mime_type');
                $t->unsignedBigInteger('size_bytes');
                $t->decimal('duration_seconds', 12, 3)->nullable();
                $t->foreignId('created_by')->constrained('users')->restrictOnDelete();
                $t->timestamps();
            });
        }
        if (! Schema::hasColumn('lessons', 'material_id')) {
            Schema::table('lessons', function (Blueprint $t): void {
                $t->foreignId('material_id')->nullable()->constrained()->restrictOnDelete();
                $t->unsignedTinyInteger('minimum_video_percent')->default(95);
                $t->unsignedInteger('minimum_reading_seconds')->default(30);
                $t->unsignedTinyInteger('minimum_scroll_percent')->default(90);
            });
        }
        if (! Schema::hasTable('lesson_progress')) {
            Schema::create('lesson_progress', function (Blueprint $t): void {
                $t->id();
                $t->foreignId('enrollment_id')->constrained()->restrictOnDelete();
                $t->foreignId('lesson_id')->constrained()->restrictOnDelete();
                $t->decimal('last_position', 12, 3)->default(0);
                $t->decimal('watched_seconds', 12, 3)->default(0);
                $t->decimal('active_seconds', 12, 3)->default(0);
                $t->decimal('scroll_percent', 5, 2)->default(0);
                $t->dateTime('opened_at');
                $t->dateTime('last_activity_at');
                $t->timestamp('completed_at')->nullable();
                $t->timestamps();
                $t->unique(['enrollment_id', 'lesson_id']);
            });
        }
        if (! Schema::hasTable('learning_sessions')) {
            Schema::create('learning_sessions', function (Blueprint $t): void {
                $t->uuid('id')->primary();
                $t->foreignId('lesson_progress_id')->constrained('lesson_progress')->restrictOnDelete();
                $t->unsignedInteger('sequence')->default(0);
                $t->decimal('last_position', 12, 3)->default(0);
                $t->string('state')->default('idle');
                $t->dateTime('heartbeat_at', 3);
                $t->timestamp('closed_at')->nullable();
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('video_watch_intervals')) {
            Schema::create('video_watch_intervals', function (Blueprint $t): void {
                $t->id();
                $t->foreignId('lesson_progress_id')->constrained('lesson_progress')->cascadeOnDelete();
                $t->decimal('start_seconds', 12, 3);
                $t->decimal('end_seconds', 12, 3);
                $t->index(['lesson_progress_id', 'start_seconds']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('video_watch_intervals');
        Schema::dropIfExists('learning_sessions');
        Schema::dropIfExists('lesson_progress');
        Schema::table('lessons', function (Blueprint $t): void {
            $t->dropConstrainedForeignId('material_id');
            $t->dropColumn(['minimum_video_percent', 'minimum_reading_seconds', 'minimum_scroll_percent']);
        });
        Schema::dropIfExists('materials');
    }
};

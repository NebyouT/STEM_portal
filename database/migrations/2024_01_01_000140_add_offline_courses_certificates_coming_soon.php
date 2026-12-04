<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add course type and offline fields
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('type', ['online', 'offline', 'hybrid'])->default('online')->after('track');
            $table->string('location')->nullable()->after('type');
            $table->string('schedule')->nullable()->after('location');
            $table->integer('max_students')->nullable()->after('schedule');
            $table->string('color_theme')->nullable()->after('max_students');
        });

        // Add practice to each lesson
        Schema::table('lessons', function (Blueprint $table) {
            $table->text('practice_prompt')->nullable()->after('duration_minutes');
            $table->text('practice_sample_answer')->nullable()->after('practice_prompt');
        });

        // Add lesson completion tracking by lecturer
        Schema::table('lessons', function (Blueprint $table) {
            $table->boolean('lecturer_marked_complete')->default(false)->after('practice_sample_answer');
            $table->timestamp('lecturer_completed_at')->nullable()->after('lecturer_marked_complete');
        });

        // Certificates table
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cohort_id')->constrained()->cascadeOnDelete();
            $table->string('certificate_number')->unique();
            $table->string('qr_code_data')->nullable();
            $table->integer('final_score')->default(0);
            $table->integer('lessons_completed')->default(0);
            $table->integer('total_lessons')->default(0);
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        // Coming soon projects
        Schema::create('coming_soon_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['project', 'course', 'program'])->default('project');
            $table->date('expected_date')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('accepting_registrations')->default(false);
            $table->integer('registrations_count')->default(0);
            $table->boolean('visible')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Coming soon registrations
        Schema::create('coming_soon_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coming_soon_project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('interest_note')->nullable();
            $table->timestamps();
        });

        // Student course progress for offline tracking
        Schema::create('offline_progress_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['present', 'absent', 'late'])->default('present');
            $table->text('lecturer_notes')->nullable();
            $table->date('session_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offline_progress_records');
        Schema::dropIfExists('coming_soon_registrations');
        Schema::dropIfExists('coming_soon_projects');
        Schema::dropIfExists('certificates');

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn(['practice_prompt', 'practice_sample_answer', 'lecturer_marked_complete', 'lecturer_completed_at']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['type', 'location', 'schedule', 'max_students', 'color_theme']);
        });
    }
};

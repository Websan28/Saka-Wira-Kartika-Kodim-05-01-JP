<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kridas', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->text('overview');
            $table->json('sections_json')->nullable();
            $table->string('pdf_filename')->nullable();
            $table->string('video_title')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('unlock_materi')->default(true);
            $table->boolean('unlock_pdf')->default(true);
            $table->boolean('unlock_video')->default(false);
            $table->boolean('unlock_kuis')->default(false);
            $table->timestamps();
        });

        Schema::create('krida_skks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krida_id')->constrained('kridas')->cascadeOnDelete();
            $table->string('title');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nta', 40)->nullable()->unique();
            $table->string('name', 120);
            $table->string('username', 60)->unique();
            $table->string('password');
            $table->enum('role', [
                'super_admin',
                'ketua',
                'bendahara',
                'sekretaris',
                'pj_krida',
                'peserta'
            ])->default('peserta')->index();
            $table->foreignId('krida_id')->nullable()->constrained('kridas')->nullOnDelete();
            $table->string('school', 120)->nullable();
            $table->enum('golongan', ['Penegak', 'Pandega'])->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('angkatan', 20)->default('2026/2027')->index();
            $table->enum('status', ['Aktif', 'Alumni'])->default('Aktif')->index();
            $table->boolean('must_change_password')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('school', 120);
            $table->enum('golongan', ['Penegak', 'Pandega']);
            $table->foreignId('krida_id')->constrained('kridas');
            $table->string('whatsapp', 30);
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('kas_settings', function (Blueprint $table) {
            $table->id();
            $table->string('angkatan', 20)->unique();
            $table->unsignedInteger('weekly_rate')->default(5000);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('kas_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('period_month', 7)->index(); // e.g. 2026-11
            $table->json('weeks_json'); // e.g. ["W1", "W2"]
            $table->unsignedInteger('amount');
            $table->string('method', 60);
            $table->string('proof_image_path')->nullable();
            $table->enum('status', ['pending', 'paid', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('kas_expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date')->index();
            $table->string('description');
            $table->string('category', 80);
            $table->unsignedInteger('amount');
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('angkatan', 20)->default('2026/2027')->index();
            $table->unsignedSmallInteger('meeting_number');
            $table->string('title');
            $table->date('meeting_date')->nullable();
            $table->text('summary')->nullable();
            $table->json('points_json');
            $table->string('attachment_path')->nullable();
            $table->boolean('unlock_materi')->default(true);
            $table->boolean('unlock_file')->default(true);
            $table->boolean('unlock_kuis')->default(false);
            $table->boolean('unlock_forum')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('meeting_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained('meetings')->cascadeOnDelete();
            $table->text('question');
            $table->json('options_json');
            $table->unsignedTinyInteger('correct_index');
            $table->text('explanation')->nullable();
            $table->timestamps();
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('meeting_id')->nullable()->constrained('meetings')->cascadeOnDelete();
            $table->foreignId('krida_id')->nullable()->constrained('kridas')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->unsignedTinyInteger('correct_count');
            $table->unsignedTinyInteger('total_questions');
            $table->unsignedSmallInteger('attempt_no')->default(1);
            $table->timestamp('submitted_at');
            $table->timestamps();
        });

        Schema::create('member_skk_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('krida_skk_id')->constrained('krida_skks')->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['formal', 'krida'])->default('krida')->index();
            $table->foreignId('krida_id')->nullable()->constrained('kridas')->nullOnDelete();
            $table->string('title');
            $table->date('activity_date')->index();
            $table->string('time_range', 60)->nullable();
            $table->string('location', 120)->nullable();
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->boolean('is_schedule')->default(true)->index();
            $table->foreignId('posted_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['belum', 'hadir', 'izin', 'alpha'])->default('belum')->index();
            $table->string('izin_category', 100)->nullable();
            $table->text('izin_note')->nullable();
            $table->timestamp('izin_submitted_at')->nullable();
            $table->string('proof_photo_path')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['activity_id', 'user_id']);
        });

        Schema::create('krida_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('from_krida_id')->constrained('kridas');
            $table->foreignId('to_krida_id')->constrained('kridas');
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();
            $table->string('identifier_text', 120);
            $table->string('whatsapp', 30);
            $table->enum('status', ['pending', 'resolved'])->default('pending')->index();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 40)->index();
            $table->text('action_detail');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('password_reset_requests');
        Schema::dropIfExists('krida_change_requests');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('member_skk_submissions');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('meeting_questions');
        Schema::dropIfExists('meetings');
        Schema::dropIfExists('kas_expenses');
        Schema::dropIfExists('kas_payments');
        Schema::dropIfExists('kas_settings');
        Schema::dropIfExists('applicants');
        Schema::dropIfExists('users');
        Schema::dropIfExists('krida_skks');
        Schema::dropIfExists('kridas');
    }
};

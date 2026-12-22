<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Feature 11: Login activity tracking
        if (!Schema::hasColumn('users', 'last_login_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('last_login_at')->nullable()->after('remember_token');
                $table->integer('login_count')->default(0)->after('last_login_at');
            });
        }

        // Feature 2: Attendance tracking
        if (!Schema::hasTable('attendance')) {
            Schema::create('attendance', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->string('class_name', 100);
                $table->date('date');
                $table->enum('status', ['present', 'absent', 'late'])->default('present');
                $table->string('session', 20)->nullable();
                $table->string('term', 10)->nullable();
                $table->unsignedBigInteger('marked_by')->nullable();
                $table->timestamps();
                $table->unique(['student_id', 'date'], 'attendance_student_date_unique');
            });
        }

        // Feature 3: Fee payment tracker
        if (!Schema::hasTable('fee_payments')) {
            Schema::create('fee_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->string('class_name', 100)->nullable();
                $table->string('session', 20)->nullable();
                $table->string('term', 10)->nullable();
                $table->decimal('amount', 10, 2)->default(0);
                $table->string('payment_method', 50)->nullable();
                $table->string('reference', 100)->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('recorded_by')->nullable();
                $table->timestamps();
            });
        }

        // Feature 7: Academic calendar
        if (!Schema::hasTable('calendar_events')) {
            Schema::create('calendar_events', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->enum('type', ['holiday', 'exam', 'event', 'term_start', 'term_end'])->default('event');
                $table->string('session', 20)->nullable();
                $table->string('term', 10)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        // Feature 9: Promotion history
        if (!Schema::hasTable('promotion_history')) {
            Schema::create('promotion_history', function (Blueprint $table) {
                $table->id();
                $table->string('from_class', 100);
                $table->string('to_class', 100);
                $table->integer('student_count')->default(0);
                $table->string('session', 20)->nullable();
                $table->unsignedBigInteger('promoted_by')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('calendar_events');
        Schema::dropIfExists('promotion_history');
    }
};

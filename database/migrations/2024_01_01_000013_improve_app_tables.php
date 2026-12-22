<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Item 2: Result locking — add term_locked to settings
        DB::table('settings')->insertOrIgnore([
            ['key' => 'term_locked', 'value' => '0'],
        ]);

        // Item 5: Session archive — add session column to assessment
        if (!Schema::hasColumn('assessment', 'session')) {
            Schema::table('assessment', function (Blueprint $table) {
                $table->string('session', 20)->nullable()->after('total');
            });
        }

        // Item 6: Class teacher comment — add to psychomotor
        if (!Schema::hasColumn('psychomotor', 'classteacher_comment')) {
            Schema::table('psychomotor', function (Blueprint $table) {
                $table->text('classteacher_comment')->nullable()->after('prin_comm');
            });
        }

        // Item 7: Days opened — add to psychomotor
        if (!Schema::hasColumn('psychomotor', 'days_opened')) {
            Schema::table('psychomotor', function (Blueprint $table) {
                $table->integer('days_opened')->default(0)->after('attendance');
            });
        }

        // Item 15: Assessment audit trail table
        if (!Schema::hasTable('assessment_logs')) {
            Schema::create('assessment_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('studentid');
                $table->string('subject');
                $table->string('session', 20)->nullable();
                $table->string('term', 10)->nullable();
                $table->decimal('old_total', 8, 2)->nullable();
                $table->decimal('new_total', 8, 2);
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('assessment', function (Blueprint $table) {
            $table->dropColumn('session');
        });

        Schema::table('psychomotor', function (Blueprint $table) {
            $table->dropColumn(['classteacher_comment', 'days_opened']);
        });

        Schema::dropIfExists('assessment_logs');

        DB::table('settings')->where('key', 'term_locked')->delete();
    }
};

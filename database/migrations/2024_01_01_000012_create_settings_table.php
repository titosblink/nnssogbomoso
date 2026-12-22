<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        DB::table('settings')->insert([
            ['key' => 'term',             'value' => '1ST'],
            ['key' => 'session',          'value' => '2025/2026'],
            ['key' => 'term_ends',        'value' => ''],
            ['key' => 'next_term_begins', 'value' => ''],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

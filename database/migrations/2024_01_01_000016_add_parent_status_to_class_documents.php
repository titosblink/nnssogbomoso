<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('class_documents', function (Blueprint $table) {
            $table->string('parent_status')->nullable()->after('type');
        });
    }

    public function down(): void {
        Schema::table('class_documents', function (Blueprint $table) {
            $table->dropColumn('parent_status');
        });
    }
};

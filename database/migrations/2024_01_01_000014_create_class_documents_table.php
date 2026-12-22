<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('class_documents', function (Blueprint $t) {
            $t->id();
            $t->string('class_name');
            $t->enum('type', ['invoice', 'assignment', 'newsletter']);
            $t->string('title');
            $t->string('filename');
            $t->string('original_name');
            $t->string('session');
            $t->string('term');
            $t->unsignedBigInteger('uploaded_by');
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('class_documents');
    }
};

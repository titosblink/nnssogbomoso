<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('classes')) {
            Schema::create('classes', function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('arm')) {
            Schema::create('arm', function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('divisions')) {
            Schema::create('divisions', function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('houses')) {
            Schema::create('houses', function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('subjects')) {
            Schema::create('subjects', function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $t) {
                $t->id();
                $t->string('studentid')->unique();
                $t->string('surname'); $t->string('othername')->nullable();
                $t->string('parent')->nullable(); $t->string('clas')->nullable();
                $t->string('gender')->nullable(); $t->string('division')->nullable();
                $t->string('house')->nullable(); $t->date('dob')->nullable();
                $t->string('states')->nullable(); $t->string('lga')->nullable();
                $t->string('place_of_birth')->nullable(); $t->string('passport')->nullable();
                $t->string('parent_address')->nullable(); $t->string('parent_phone')->nullable();
                $t->string('firstname')->nullable(); $t->string('lastname')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('assessment')) {
            Schema::create('assessment', function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('studentid');
                $t->string('subject'); $t->decimal('firstterm',5,2)->default(0);
                $t->decimal('secondterm',5,2)->default(0); $t->decimal('firsttest',5,2)->default(0);
                $t->decimal('secondtest',5,2)->default(0); $t->decimal('exam',5,2)->default(0);
                $t->decimal('total',6,2)->default(0); $t->string('grade')->nullable();
                $t->string('remark')->nullable(); $t->integer('sbjposi')->default(0);
                $t->decimal('classave',5,2)->default(0); $t->timestamps();
            });
        }
        if (!Schema::hasTable('psychomotor')) {
            Schema::create('psychomotor', function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('studentid');
                foreach(['punctuality','neatness','leadership','demeanor','honesty','friendliness',
                         'obedience','selfcontrol','cooperation','attentiveness','initiative',
                         'organisation','perseverance','fluency','sports','cultural','technical','labour'] as $col) {
                    $t->tinyInteger($col)->nullable();
                }
                $t->integer('attendance')->nullable(); $t->text('prin_comm')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('principalcomments')) {
            Schema::create('principalcomments', function (Blueprint $t) {
                $t->id(); $t->text('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('class_user')) {
            Schema::create('class_user', function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('class_id');
                $t->string('subject')->nullable(); $t->unsignedBigInteger('user_id');
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('classteach_user')) {
            Schema::create('classteach_user', function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('ClassId');
                $t->unsignedBigInteger('techears'); $t->unsignedBigInteger('user_id');
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('subj_user')) {
            Schema::create('subj_user', function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('subjectsId');
                $t->unsignedBigInteger('class_id'); $t->unsignedBigInteger('techears');
                $t->unsignedBigInteger('user_id'); $t->timestamps();
            });
        }
    }
    public function down(): void {
        foreach(['subj_user','classteach_user','class_user','principalcomments',
                 'psychomotor','assessment','students','subjects','houses','divisions','arm','classes'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

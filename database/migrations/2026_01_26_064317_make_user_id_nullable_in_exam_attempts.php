<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
            $table->integer('exam_id')->nullable()->change();
            $table->integer('course_id')->nullable()->change();

            $table->text('total_questions')->nullable()->change();
            $table->text('attempted_questions')->nullable()->change();
            $table->json('answers')->nullable()->change();

            $table->integer('total')->nullable()->change();
            $table->integer('attempted')->nullable()->change();
            $table->integer('correct')->nullable()->change();
            $table->integer('wrong')->nullable()->change();
            $table->integer('unattempted')->nullable()->change();

            $table->decimal('accuracy', 5, 2)->nullable()->change();
            $table->decimal('percentage', 5, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->integer('user_id')->nullable(false)->change();
            $table->integer('exam_id')->nullable(false)->change();
            $table->integer('course_id')->nullable(false)->change();

            $table->text('total_questions')->nullable(false)->change();
            $table->text('attempted_questions')->nullable(false)->change();
            $table->json('answers')->nullable(false)->change();
            $table->integer('total')->nullable(false)->change();
            $table->integer('attempted')->nullable(false)->change();
            $table->integer('correct')->nullable(false)->change();
            $table->integer('wrong')->nullable(false)->change();
            $table->integer('unattempted')->nullable(false)->change();
            $table->decimal('accuracy', 5, 2)->nullable(false)->change();
            $table->decimal('percentage', 5, 2)->nullable(false)->change();
        });
    }
};

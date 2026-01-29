<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();

            $table->integer('user_id');
            $table->integer('exam_id');
            $table->integer('course_id');
            $table->text('total_questions')->comment('comma separated question ids');
            $table->text('attempted_questions')->nullable()->comment('comma separated attempted question ids');
            $table->json('answers')->nullable()->comment('question_id => selected_answer');
            $table->integer('total');
            $table->integer('attempted');
            $table->integer('correct');
            $table->integer('wrong');
            $table->integer('unattempted');
            $table->decimal('accuracy', 5, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('performance', 20)->nullable();
            $table->timestamps();
            $table->index(['user_id','exam_id','course_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};

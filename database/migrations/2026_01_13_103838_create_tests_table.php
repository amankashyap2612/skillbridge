<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id')->nullable();
            $table->integer('course_id')->nullable();
            $table->string('title')->nullable();
            $table->integer('duration')->nullable(); // minutes
            $table->integer('total_marks')->nullable();
            $table->integer('pass_marks')->nullable();
            $table->boolean('negative_marking')->default(false);
            $table->float('negative_marks')->default(0);
            $table->boolean('is_paid')->default(false);
            $table->decimal('price', 8, 2)->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};

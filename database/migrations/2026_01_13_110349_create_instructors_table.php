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
       Schema::create('instructors', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('designation')->nullable();   // eg: Web Developer, Trainer
        $table->string('image')->nullable();         // profile photo
        $table->text('bio')->nullable();              // about instructor
        $table->text('dob')->nullable();              // about instructor
        $table->string('email')->nullable();
        $table->string('aadhar_no')->nullable();
        $table->string('aadhar_file')->nullable();
        $table->string('pan_no')->nullable();
        $table->string('pan_file')->nullable();
        $table->string('phone')->nullable();
        $table->string('facebook')->nullable();
        $table->string('twitter')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('salary')->nullable();
        $table->string('joining_date')->nullable();
        $table->string('anniversary_date')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};

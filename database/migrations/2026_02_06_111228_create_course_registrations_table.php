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
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('mobile');
            $table->string('email');
            $table->string('course');
            $table->string('branch');
            $table->string('age_class')->nullable();
            $table->text('additional_info')->nullable();
            $table->enum('status', ['pending', 'contacted', 'joined', 'cancelled', 'waiting_list'])->default('pending');
            $table->string('reference_number')->unique()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
    }
};

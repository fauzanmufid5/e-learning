<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_bank', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users');
            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->text('question');
            $table->string('type')->default('multiple_choice');
            $table->json('options')->nullable();
            $table->text('answer');
            $table->enum('difficulty', ['mudah', 'sedang', 'sulit'])->default('sedang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bank');
    }
};

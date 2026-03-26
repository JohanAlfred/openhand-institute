<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->enum('level', ['AL', 'OL']);
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('academic_year');
            $table->enum('status', ['active', 'inactive', 'completed'])->default('active');
            $table->integer('max_students')->default(30);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->unique(['subject_id', 'level', 'academic_year', 'teacher_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
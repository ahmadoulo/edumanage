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
        // Check if the table exists before trying to create it
        if (!Schema::hasTable('recommendations')) {
            Schema::create('recommendations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('school_year_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type'); // 'exercise', 'video', 'tutor_meeting', 'book', etc.
                $table->string('title');
                $table->text('description');
                $table->text('content')->nullable(); // For storing detailed content or links
                $table->boolean('is_completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->boolean('is_ai_generated')->default(false);
                $table->json('ai_metadata')->nullable(); // For storing AI generation metadata
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};

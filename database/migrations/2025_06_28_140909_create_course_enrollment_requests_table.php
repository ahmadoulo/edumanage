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
        Schema::create('course_enrollment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('student_message')->nullable(); // Message from student when requesting
            $table->text('admin_message')->nullable(); // Message from admin when approving/rejecting
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null'); // Admin who approved/rejected
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
            
            // Prevent duplicate requests for the same course by the same user
            $table->unique(['user_id', 'course_id']);
            
            // Add indexes for better performance
            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'status']);
            $table->index(['course_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_enrollment_requests');
    }
};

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
        Schema::create('bulletin_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulletin_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->decimal('grade', 5, 2);
            $table->decimal('coefficient', 3, 1);
            $table->decimal('weighted_grade', 5, 2);
            $table->integer('rank')->nullable();
            $table->text('teacher_comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletin_details');
    }
};

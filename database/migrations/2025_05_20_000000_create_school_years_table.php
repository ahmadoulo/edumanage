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
        Schema::create('school_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "2023-2024"
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });

        // Add school_year_id to existing tables
        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->after('educational_level_id')->constrained('school_years')->nullOnDelete();
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->after('class_id')->constrained('school_years')->nullOnDelete();
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->after('subject_id')->constrained('school_years')->nullOnDelete();
        });

        Schema::table('timetables', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->after('school_class_id')->constrained('school_years')->nullOnDelete();
        });

        // Update bulletins table to use foreign key instead of string
        Schema::table('bulletins', function (Blueprint $table) {
            // Add new column
            $table->foreignId('school_year_id')->nullable()->after('class_id')->constrained('school_years')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove foreign keys first
        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropForeign(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('timetables', function (Blueprint $table) {
            $table->dropForeign(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropForeign(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::dropIfExists('school_years');
    }
};

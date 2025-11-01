<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if the column exists before trying to add it
        if (!Schema::hasColumn('events', 'school_year_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->foreignId('school_year_id')->nullable()->constrained('school_years');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('events', 'school_year_id')) {
            // Try to drop the foreign key constraint directly using DB::statement
            try {
                DB::statement('ALTER TABLE events DROP FOREIGN KEY events_school_year_id_foreign');
            } catch (\Exception $e) {
                // Foreign key constraint might not exist
            }

            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('school_year_id');
            });
        }
    }
};

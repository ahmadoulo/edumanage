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
        // Only add is_public if it does not exist
        if (!Schema::hasColumn('events', 'is_public')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('is_public')->default(true)->after('created_by');
            });
        }
        // Only add school_id if it does not exist
        if (!Schema::hasColumn('events', 'school_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('is_public')->constrained()->nullOnDelete();
            });
        }
        // Only add school_year_id if it does not exist
        if (!Schema::hasColumn('events', 'school_year_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->foreignId('school_year_id')->nullable()->after('school_id')->constrained()->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['is_public', 'school_id', 'school_year_id']);
        });
    }
};

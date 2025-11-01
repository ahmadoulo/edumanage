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
        Schema::table('students', function (Blueprint $table) {
            $table->string('matricule')->nullable()->after('identity_number');
            // Create a unique index across matricule and school_id
            $table->unique(['matricule', 'school_id'], 'students_matricule_school_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_matricule_school_id_unique');
            $table->dropColumn('matricule');
        });
    }
};

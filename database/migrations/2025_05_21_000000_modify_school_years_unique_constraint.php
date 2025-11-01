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
        // Check if the school_id column exists before trying to add it
        if (!Schema::hasColumn('school_years', 'school_id')) {
            // Add the school_id column
            Schema::table('school_years', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Try to drop the unique constraint if it exists
        try {
            Schema::table('school_years', function (Blueprint $table) {
                $table->dropUnique('school_years_name_unique');
            });
        } catch (\Exception $e) {
            // Ignore the error if the constraint doesn't exist
        }

        // Add the new unique constraint
        Schema::table('school_years', function (Blueprint $table) {
            // Ajouter une nouvelle contrainte d'unicité combinant le nom et l'ID de l'école
            $table->unique(['name', 'school_id'], 'school_years_name_school_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Try to drop the unique constraint
        try {
            Schema::table('school_years', function (Blueprint $table) {
                // Supprimer la contrainte d'unicité combinée
                $table->dropUnique('school_years_name_school_id_unique');

                // Rétablir la contrainte d'unicité sur le nom uniquement
                $table->unique('name', 'school_years_name_unique');
            });
        } catch (\Exception $e) {
            // Ignore errors if constraints don't exist
        }

        // Remove the school_id column if it exists
        if (Schema::hasColumn('school_years', 'school_id')) {
            // Try to drop the foreign key constraint directly
            try {
                DB::statement('ALTER TABLE school_years DROP FOREIGN KEY school_years_school_id_foreign');
            } catch (\Exception $e) {
                // Foreign key constraint might not exist
            }

            Schema::table('school_years', function (Blueprint $table) {
                $table->dropColumn('school_id');
            });
        }
    }
};

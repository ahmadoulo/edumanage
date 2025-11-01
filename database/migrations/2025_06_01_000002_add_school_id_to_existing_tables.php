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
        // Add school_id to users table
        if (!Schema::hasColumn('users', 'school_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to school_years table
        if (!Schema::hasColumn('school_years', 'school_id')) {
            Schema::table('school_years', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to educational_levels table
        if (!Schema::hasColumn('educational_levels', 'school_id')) {
            Schema::table('educational_levels', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to school_classes table
        if (!Schema::hasColumn('school_classes', 'school_id')) {
            Schema::table('school_classes', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to teachers table
        if (!Schema::hasColumn('teachers', 'school_id')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to students table
        if (!Schema::hasColumn('students', 'school_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to guardians table - already added in a previous migration
        // if (!Schema::hasColumn('guardians', 'school_id')) {
        //     Schema::table('guardians', function (Blueprint $table) {
        //         $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
        //     });
        // }

        // Add school_id to subjects table
        if (!Schema::hasColumn('subjects', 'school_id')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to payments table
        if (!Schema::hasColumn('payments', 'school_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to events table
        if (!Schema::hasColumn('events', 'school_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add is_public and school_year_id to events table if not exists (for test compatibility)
        if (!Schema::hasColumn('events', 'is_public')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('is_public')->default(true)->after('created_by');
            });
        }
        if (!Schema::hasColumn('events', 'school_year_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->foreignId('school_year_id')->nullable()->constrained('school_years');
            });
        }

        // Add school_id to accountants table
        if (!Schema::hasColumn('accountants', 'school_id')) {
            Schema::table('accountants', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to timetables table
        if (!Schema::hasColumn('timetables', 'school_id')) {
            Schema::table('timetables', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to grades table
        if (!Schema::hasColumn('grades', 'school_id')) {
            Schema::table('grades', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to bulletins table
        if (!Schema::hasColumn('bulletins', 'school_id')) {
            Schema::table('bulletins', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to event_registrations table
        if (!Schema::hasColumn('event_registrations', 'school_id')) {
            Schema::table('event_registrations', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        // Add school_id to event_payments table
        if (!Schema::hasColumn('event_payments', 'school_id')) {
            Schema::table('event_payments', function (Blueprint $table) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove school_id from all tables
        Schema::table('event_payments', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('timetables', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('accountants', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        // Schema::table('guardians', function (Blueprint $table) {
        //     $table->dropForeign(['school_id']);
        //     $table->dropColumn('school_id');
        // });

        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('educational_levels', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('school_years', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });
    }
};

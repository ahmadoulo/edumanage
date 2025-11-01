<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update timetables with the school_id of their associated class (compatible with SQLite and MySQL)
        $timetables = DB::table('timetables')->whereNull('school_id')->get();
        foreach ($timetables as $timetable) {
            $schoolClass = DB::table('school_classes')->where('id', $timetable->school_class_id)->first();
            if ($schoolClass && $schoolClass->school_id) {
                DB::table('timetables')->where('id', $timetable->id)->update(['school_id' => $schoolClass->school_id]);
            }
        }
        // Update timetables with the school_year_id of their associated class
        $timetables = DB::table('timetables')->whereNull('school_year_id')->get();
        foreach ($timetables as $timetable) {
            $schoolClass = DB::table('school_classes')->where('id', $timetable->school_class_id)->first();
            if ($schoolClass && $schoolClass->school_year_id) {
                DB::table('timetables')->where('id', $timetable->id)->update(['school_year_id' => $schoolClass->school_year_id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cette migration ne peut pas être annulée de manière sécurisée
    }
};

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
        // Update users with the school_id of their associated student
        $users = DB::table('users')->whereNull('school_id')->get();
        foreach ($users as $user) {
            $student = DB::table('students')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($student) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $student->school_id]);
            }
        }
        // Update users with the school_id of their associated guardian
        foreach ($users as $user) {
            $guardian = DB::table('guardians')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($guardian) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $guardian->school_id]);
            }
        }
        // Update users with the school_id of their associated teacher
        foreach ($users as $user) {
            $teacher = DB::table('teachers')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($teacher) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $teacher->school_id]);
            }
        }
        // Update students with the school_id of their associated class
        $students = DB::table('students')->whereNull('school_id')->get();
        foreach ($students as $student) {
            $schoolClass = DB::table('school_classes')->where('id', $student->class_id)->whereNotNull('school_id')->first();
            if ($schoolClass) {
                DB::table('students')->where('id', $student->id)->update(['school_id' => $schoolClass->school_id]);
            }
        }
        // Update guardians with the school_id of their associated students
        $guardians = DB::table('guardians')->whereNull('school_id')->get();
        foreach ($guardians as $guardian) {
            $student = DB::table('guardian_student')->where('guardian_id', $guardian->id)
                ->join('students', 'guardian_student.student_id', '=', 'students.id')
                ->whereNotNull('students.school_id')
                ->select('students.school_id')
                ->first();
            if ($student) {
                DB::table('guardians')->where('id', $guardian->id)->update(['school_id' => $student->school_id]);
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

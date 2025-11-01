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
        // Mettre à jour les utilisateurs avec le school_id de leur étudiant associé
        $users = DB::table('users')->whereNull('school_id')->get();
        foreach ($users as $user) {
            $student = DB::table('students')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($student) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $student->school_id]);
            }
        }
        // Mettre à jour les utilisateurs avec le school_id de leur parent associé
        foreach ($users as $user) {
            $guardian = DB::table('guardians')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($guardian) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $guardian->school_id]);
            }
        }
        // Mettre à jour les utilisateurs avec le school_id de leur enseignant associé
        foreach ($users as $user) {
            $teacher = DB::table('teachers')->where('user_id', $user->id)->whereNotNull('school_id')->first();
            if ($teacher) {
                DB::table('users')->where('id', $user->id)->update(['school_id' => $teacher->school_id]);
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

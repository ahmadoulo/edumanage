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
        // Update teachers with the school_id of their associated user (compatible with SQLite and MySQL)
        $teachers = DB::table('teachers')->whereNull('school_id')->get();
        foreach ($teachers as $teacher) {
            $user = DB::table('users')->where('id', $teacher->user_id)->first();
            if ($user && $user->school_id) {
                DB::table('teachers')->where('id', $teacher->id)->update(['school_id' => $user->school_id]);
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

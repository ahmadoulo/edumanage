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
        Schema::table('transports', function (Blueprint $table) {
            $table->integer('capacity')->default(0)->after('route_description');
            $table->string('gps_id')->nullable()->after('capacity');
            $table->string('current_location')->nullable()->after('gps_id');
            $table->timestamp('last_updated')->nullable()->after('current_location');
            $table->string('estimated_arrival_time')->nullable()->after('last_updated');
            $table->string('status')->default('inactive')->after('estimated_arrival_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->dropColumn([
                'capacity',
                'gps_id',
                'current_location',
                'last_updated',
                'estimated_arrival_time',
                'status'
            ]);
        });
    }
};

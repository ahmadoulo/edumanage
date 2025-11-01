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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->after('payment_method');
            $table->string('payer_id')->nullable()->after('transaction_id');
            $table->string('payer_email')->nullable()->after('payer_id');
            $table->json('payment_details')->nullable()->after('payer_email');
            $table->enum('payment_gateway', ['manual', 'paypal', 'stripe', 'other'])->default('manual')->after('payment_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'transaction_id',
                'payer_id',
                'payer_email',
                'payment_details',
                'payment_gateway'
            ]);
        });
    }
};

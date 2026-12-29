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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->after('tracking_id');
            $table->string('card_holder')->nullable()->after('bank_name');
            $table->string('card_last4', 4)->nullable()->after('card_holder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'card_holder', 'card_last4']);
        });
    }
};

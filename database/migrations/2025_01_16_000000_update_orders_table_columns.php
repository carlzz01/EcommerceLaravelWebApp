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
            // Drop old columns
            $table->dropColumn([
                'shipping_name',
                'shipping_address',
                'shipping_city',
                'shipping_phone',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            // Add new columns
            $table->string('name')->after('total_price');
            $table->string('email')->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('address_line_1')->after('phone');
            $table->string('city')->after('address_line_1');
            $table->string('payment_method')->nullable()->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn([
                'name',
                'email',
                'phone',
                'address_line_1',
                'city',
                'payment_method',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            // Restore old columns
            $table->string('shipping_name');
            $table->string('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_phone');
        });
    }
};

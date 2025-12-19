<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['shipping_method', 'shipping_fee']);

            // Add foreign key to shippings table
            $table->unsignedBigInteger('shipping_id')->nullable()->after('service_fee');
            $table->foreign('shipping_id')->references('id')->on('shippings')->onDelete('set null');
        });
    }
};

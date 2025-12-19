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
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('reviews_count')->default(0)->after('qty_vendu');
            $table->decimal('rating', 3, 2)->default(0)->after('reviews_count');
            // rating decimal with 3 total digits and 2 decimals, e.g. 4.75
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['reviews_count', 'rating']);
        });
    }

};

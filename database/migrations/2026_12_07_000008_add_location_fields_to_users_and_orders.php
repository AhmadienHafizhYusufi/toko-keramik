<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('phone');
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('gmaps_url')->nullable()->after('longitude');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_lat', 10, 7)->nullable()->after('shipping_address');
            $table->decimal('shipping_lng', 10, 7)->nullable()->after('shipping_lat');
            $table->string('shipping_gmaps_url')->nullable()->after('shipping_lng');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['address', 'latitude', 'longitude', 'gmaps_url']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_lat', 'shipping_lng', 'shipping_gmaps_url']);
        });
    }
};

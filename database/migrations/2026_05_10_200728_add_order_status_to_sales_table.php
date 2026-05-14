<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderStatusToSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('order_status')->default('pending')->after('status');
            $table->timestamp('order_status_updated_at')->nullable()->after('order_status');
            $table->text('shipping_address')->nullable()->after('notes');
            $table->string('phone')->nullable()->after('shipping_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['order_status', 'order_status_updated_at', 'shipping_address', 'phone']);
        });
    }
}

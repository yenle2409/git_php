<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order', function (Blueprint $table) {
            $table->integer('total_price')->after('order_code')->nullable();
            $table->integer('discount')->after('order_code')->nullable();
            $table->string( 'email',255)->after('order_code')->nullable();
            $table->string('phone',20)->after('order_code')->nullable();
            $table->text('address')->after('order_code')->nullable();
            $table->string( 'payment_method',50)->after('order_code')->nullable();
            $table->tinyInteger('payment_status')->after('order_code')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order', function (Blueprint $table) {
            $table->dropColumn('total_price');
            $table->dropColumn('discount');
            $table->dropColumn('email');
            $table->dropColumn('phone');
            $table->dropColumn('address');
            $table->dropColumn('payment_method');
            $table->dropColumn('payment_status');
        });
    }
}

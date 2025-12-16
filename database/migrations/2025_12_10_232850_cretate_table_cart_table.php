<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CretateTableCartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->integer('cus_id')->nullable();
            $table->bigInteger('price_total')->nullable();
            $table->bigInteger('discount_amount')->nullable();
            $table->tinyInteger('status')->comment('0: INACTIVE, 1: ACTIVE');
            $table->timestamps();
        });
        Schema::create('cart_detail', function (Blueprint $table) {
            $table->id();
            $table->string('cart_id', 255);
            $table->string('product_id', 255);
            $table->string('product_name', 255)->nullable();
            $table->string('qty', 255)->nullable();
            $table->string('price', 255)->nullable();
            $table->tinyInteger('status')->comment('0: INACTIVE, 1: ACTIVE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cart');
        Schema::dropIfExists('cart_detail');
    }
}

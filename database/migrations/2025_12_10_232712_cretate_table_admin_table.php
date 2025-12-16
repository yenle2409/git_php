<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CretateTableAdminTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 255);
            $table->string('last_name', 255);
            $table->string('email', 255);
            $table->string('image', 255)->nullable();
            $table->string('password', 255);
            $table->string('phone_number', 255);
            $table->bigInteger('role_id');
            $table->text('address')->nullable();
            $table->date('dob')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('admins');
    }
}

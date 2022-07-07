<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->longtext('products'); // [{"id" => 1, "options" => [1,2], "price" => 20000}, {"id" => 4, "options" => [], "price" => 10000}]
            $table->integer('price');
            $table->longtext('details')->nullable();
            $table->integer('status'); // 0 Waiting 1 Pending , 2 Done , 3 Canceled , 4 Error (Not Payed)
            $table->softDeletes();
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
        Schema::dropIfExists('orders');
    }
};

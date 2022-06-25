<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->string('details');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories');
            $table->string('options')->nullable(); // [1,2,3]
            $table->integer('price');
            $table->string('tags')->nullable(); // ["tag","tag","tag"]
            $table->unsignedSmallInteger('is_top'); // 1 Yes , 0 No
            $table->integer('off')->default(0); // %
            $table->unsignedSmallInteger('enabled')->default(1); // 1 Active , 0 Deactive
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
        Schema::dropIfExists('products');
    }
}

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
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id'); 
            $table->bigInteger('user_id');
            $table->enum('side', ['buy' , 'sell']); 
            $table->decimal('buy_price', 18, 8);
            $table->decimal('sell_price', 18, 8);
            $table->decimal('amount', 18, 8);
            $table->enum('currency',['ETH' , 'BTC']); 
            $table->enum('status', ['open', 'matched' ,'canceled'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

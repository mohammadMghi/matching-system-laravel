<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->numberBetween(1, 100),
            'side' => 'sell',
            'buy_price' => $this->faker->randomFloat(2, 100, 600),  
            'sell_price' => $this->faker->randomFloat(2, 100, 600),  
            'amount' => $this->faker->randomFloat(1, 1, 10),   
            'status' => 'open',
            'currency' => $this->faker->randomElement(['ETH' , 'BTC']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

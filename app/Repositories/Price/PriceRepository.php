<?php

namespace App\Repositories\Price;

use App\Models\Price;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class PriceRepository implements PriceRepositoryInterface
{ 
   public function store(string $pair, float $price): void
    {
        Price::create([
            'pair' => $pair,
            'price' => $price,
            'fetched_at' => now()
        ]);
        Redis::set("price:$pair", $price);
    }

    public function getLatest(string $pair): ?float
    {
        $cached = Redis::get("price:$pair");
        if ($cached) {
            return (float) $cached;
        }

        return Price::where('pair', $pair)->latest('fetched_at')->value('price');
    }
}

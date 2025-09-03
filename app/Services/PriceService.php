<?php

namespace App\Services;

use App\Events\PriceUpdated;
use App\Repositories\Price\PriceRepositoryInterface;
use GuzzleHttp\Client; 
use Illuminate\Support\Facades\Log;

class PriceService
{
    protected $client;
    protected $priceRepo;

    public function __construct(PriceRepositoryInterface $priceRepo)
    {
        $this->client = new Client(['base_uri' => 'https://api.binance.com']);
        $this->priceRepo = $priceRepo;
    }

    public function fetchAndStorePrices()
    {
        $pairs = ['BTCUSDT', 'ETHUSDT'];

        foreach ($pairs as $pair) {
            try {
                $response = $this->client->get("/api/v3/ticker/price?symbol={$pair}" , [
                    'proxy' => 'http://127.0.0.1:2080'
                ]);
                $data = json_decode($response->getBody(), true);
                $price = (float) $data['price'];
            
                $this->priceRepo->store($pair, $price);
            
                // event(new PriceUpdated($pair, $price));
                
                Log::info("Fetched price for {$pair}: {$price}");
            } catch (\Exception $e) {
                Log::error("Failed to fetch price for {$pair}: " . $e->getMessage());
            }
        }
    }
}

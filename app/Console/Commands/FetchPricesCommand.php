<?php

namespace App\Console\Commands;
  
use App\Services\PriceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class FetchPricesCommand extends Command
{
    protected $signature = 'prices:fetch';
    protected $description = 'Fetch latest crypto prices';

    protected $priceService;

    public function __construct(PriceService $priceService)
    {
        Redis::del('orders:all');
        parent::__construct();
        $this->priceService = $priceService;
    }

    public function handle()
    {
        $this->priceService->fetchAndStorePrices();
        $this->info('Prices fetched at ' . now());
    }
}

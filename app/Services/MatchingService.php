<?php 

namespace App\Services;

use App\Repositories\Order\OrderRepositoryInterface; 
use Illuminate\Support\Facades\Log;

class MatchingService {
     protected $orderRepo;
     protected $priceRepo;

    public function __construct(
        OrderRepositoryInterface $orderRepo 
        )
    {
        $this->orderRepo = $orderRepo; 
    }

    public function match()
    { 
        $openOrders = $this->orderRepo->getOrders('open'); 
      
        if($openOrders == null) {
            Log::info("Orders is null");
            return;
        } 
        
        $matchedCounter = 0;  

        foreach ($openOrders as $openOrder) { 
            $buyPrice = $openOrder[0]['buy_price']; 
            $sellPrice = $openOrder[0]['sell_price'];   
            $orderId = $openOrder[0]['id'];
  
            if ($buyPrice >= $sellPrice) {
                $matchedCounter++;
                $this->orderRepo->updateStatus($orderId , 'matched');
                $this->orderRepo->updateSide($orderId , 'sell');
            } 
        } 

        if($matchedCounter == 0) {
            $this->orderRepo->flushToDatabase();
            Log::info("flushToDatabase"); 
        }

        Log::info("matched Counter : {$matchedCounter}"); 

        return [
            'matched_eth_counter' => $matchedCounter, 
        ];
    }
}
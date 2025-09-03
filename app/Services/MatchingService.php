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
        $usersOrders = $this->orderRepo->getOrders('open'); 
  
        if($usersOrders == null) {
            Log::info("Orders is null");
            return;
        } 
       
        $matchedCounter = 0;  

        foreach($usersOrders as $user_id => $orders)
        {
            foreach ($orders as $openOrder) {
                $buyPrice = $openOrder['buy_price']; 
                $sellPrice = $openOrder['sell_price'];   
                $orderId = $openOrder['id'];
        
                if ($buyPrice >= $sellPrice) {
                    $matchedCounter++;
                    $this->orderRepo->updateStatus($orderId , 'matched');
                    $this->orderRepo->updateSide($orderId , 'sell');
                } 
            } 
        }
    

        if($matchedCounter == 0) {
            $this->orderRepo->flushToDatabase();
            Log::info("Flushed to database"); 
            exit("All recoreds getting matched and prepare on the database.\n");
        }

        Log::info("matched Counter : {$matchedCounter}"); 

        return [
            'matched_eth_counter' => $matchedCounter, 
        ];
    }
}
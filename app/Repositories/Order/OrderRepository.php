<?php 

namespace App\Repositories\Order;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class OrderRepository implements OrderRepositoryInterface
{
    protected $cacheKey = 'orders:all';

    public function create(array $data)
    {
        return Order::create($data);
    }

    protected function cacheAllOrders()
    { 
        Redis::pipeline(function ($pipe) {
            Order::chunk(5000, function ($orders) use ($pipe) {
                foreach ($orders as $order) {
                    $pipe->hset($this->cacheKey, $order->id, json_encode($order));
                }
            });
        });
    }

    public function getOrders(string $status)
    {
        $cached = Redis::hgetall($this->cacheKey);
        if (empty($cached)) {
            $this->cacheAllOrders();
            $cached = Redis::hgetall($this->cacheKey);
        } 
 
        return collect($cached)
            ->map(fn($o) => json_decode($o, true))
            ->groupBy('user_id')
            ->map(function ($orders) use ($status) {
                $sorted = $orders->sortBy('created_at'); 
                return $sorted->where('status', $status)->values();
            })
            ->toArray();
    }

    public function updateStatus($orderId, $status)
    {
        $orderData = Redis::hget($this->cacheKey, $orderId);

        if (!$orderData) return false;

        $order = json_decode($orderData, true);
        $order['status'] = $status;

        Redis::hset($this->cacheKey, $orderId, json_encode($order));
        return true;
    }

    public function updateSide($orderId, $side)
    {
        $orderData = Redis::hget($this->cacheKey, $orderId);

        if (!$orderData) return false;

        $order = json_decode($orderData, true);
        $order['side'] = $side;

        Redis::hset($this->cacheKey, $orderId, json_encode($order));
        return true;
    }

    public function flushToDatabase()
    {
        $cachedOrders = Redis::hgetall($this->cacheKey);

        foreach ($cachedOrders as $orderId => $orderJson) {
            $order = json_decode($orderJson, true);

            Order::where('id', $orderId)->update([
                'status' => $order['status'],
                'side'   => $order['side'] ?? null,
            ]);
        }
    }
}

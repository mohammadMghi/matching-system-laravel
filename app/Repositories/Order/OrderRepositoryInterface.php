<?php 

namespace App\Repositories\Order;

interface OrderRepositoryInterface {
    public function create(array $data);
    public function getOrders(string $position);
    public function updateStatus($orderId, $status);
    public function updateSide($orderId,$side);
    public function flushToDatabase(); 
}
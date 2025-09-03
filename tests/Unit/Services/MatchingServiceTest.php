<?php

namespace Tests\Unit\Services;

use App\Repositories\Order\OrderRepositoryInterface;
use App\Repositories\Price\PriceRepositoryInterface;
use App\Services\MatchingService;
use Illuminate\Support\Facades\Log;
use Mockery;
use PHPUnit\Framework\TestCase;

class MatchingServiceTest extends TestCase
{
    protected $orderRepo;
    protected $priceRepo;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orderRepo = Mockery::mock(OrderRepositoryInterface::class);
        $this->priceRepo = Mockery::mock(PriceRepositoryInterface::class);

        $this->service = new MatchingService($this->orderRepo, $this->priceRepo);

        Log::spy(); 
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_match_with_no_orders()
    {
        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn(null);

        $this->priceRepo->shouldReceive('getLatest')->never();

        $this->service->match();

        Log::shouldHaveReceived('info')->with('Orders is null');
    }

    public function test_match_triggers_buy_eth()
    {
        $orders = [
            [
                [
                    'id' => 1,
                    'currency' => 'ETH',
                    'buy_price' => 1000.100,
                    'sell_price' => 1500.2563,
                    'status' => 'start',
                ]
            ]
        ];

        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn($orders);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('ETHUSDT')
            ->andReturn(1200.254);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('BTCUSDT')
            ->andReturn(0);

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(1, 'buy');

        $result = $this->service->match();

        $this->assertEquals([
            'buy_eth_counter' => 1,
            'buy_btc_counter' => 0,
            'sell_eth_counter' => 0,
            'sell_btc_counter' => 0,
        ], $result);

        Log::shouldHaveReceived('info')->with('buy ETH Counter : 1');
    }

    public function test_match_triggers_buy_btc()
    {
        $orders = [
            [
                [
                    'id' => 1,
                    'currency' => 'BTC',
                    'buy_price' => 1000.254,
                    'sell_price' => 1500.254,
                    'status' => 'start',
                ]
            ]
        ];

        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn($orders);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('ETHUSDT')
            ->andReturn(0);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('BTCUSDT')
            ->andReturn(1200.248);

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(1, 'buy');

        $result = $this->service->match();
       
        $this->assertEquals([
            'buy_eth_counter' => 0,
            'buy_btc_counter' => 1,
            'sell_eth_counter' => 0,
            'sell_btc_counter' => 0,
        ], $result);

        Log::shouldHaveReceived('info')->with('buy BTC Counter : 1');
    }

    public function test_match_triggers_sell_eth()
    {
        $orders = [
            [
                [
                    'id' => 1,
                    'currency' => 'ETH',
                    'buy_price' => 1000.014,
                    'sell_price' => 1500.248,
                    'status' => 'buy',
                ]
            ]
        ];

        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn($orders);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('ETHUSDT')
            ->andReturn(1600.986);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('BTCUSDT')
            ->andReturn(0);

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(1, 'sell');

        $this->orderRepo->shouldReceive('updatePosition')
            ->once()
            ->with(1, 'closed');

        $result = $this->service->match();
       
        $this->assertEquals([
            'buy_eth_counter' => 0,
            'buy_btc_counter' => 0,
            'sell_eth_counter' => 1,
            'sell_btc_counter' => 0,
        ], $result);

        Log::shouldHaveReceived('info')->with('sell ETH Counter : 1');
    }

    public function test_match_triggers_sell_btc()
    {
        $orders = [
            [
                [
                    'id' => 1,
                    'currency' => 'BTC',
                    'buy_price' => 1000.014,
                    'sell_price' => 1500.248,
                    'status' => 'buy',
                ]
            ]
        ];

        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn($orders);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('ETHUSDT')
            ->andReturn(0);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('BTCUSDT')
            ->andReturn(1600.986);

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(1, 'sell');

        $this->orderRepo->shouldReceive('updatePosition')
            ->once()
            ->with(1, 'closed');

        $result = $this->service->match();
       
        $this->assertEquals([
            'buy_eth_counter' => 0,
            'buy_btc_counter' => 0,
            'sell_eth_counter' => 0,
            'sell_btc_counter' => 1,
        ], $result);

        Log::shouldHaveReceived('info')->with('sell BTC Counter : 1');
    }

    public function test_match_triggers_sell_btc_and_buy_eth()
    {
        $orders = [
            [
                [
                    'id' => 1,
                    'currency' => 'BTC',
                    'buy_price' => 1000.014,
                    'sell_price' => 1500.248,
                    'status' => 'buy',
                ]
            ],
            [
                [
                    'id' => 2,
                    'currency' => 'ETH',
                    'buy_price' => 1000.014,
                    'sell_price' => 1500.248,
                    'status' => 'start',
                ]
            ]
        ];

        $this->orderRepo->shouldReceive('getOrders')
            ->once()
            ->with('open')
            ->andReturn($orders);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('ETHUSDT')
            ->andReturn(1001.014);

        $this->priceRepo->shouldReceive('getLatest')
            ->once()
            ->with('BTCUSDT')
            ->andReturn(1600.986);

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(1, 'sell');

        $this->orderRepo->shouldReceive('updatePosition')
            ->once()
            ->with(1, 'closed');

        $this->orderRepo->shouldReceive('updateStatus')
            ->once()
            ->with(2, 'buy');

        $result = $this->service->match();
       
        $this->assertEquals([
            'buy_eth_counter' => 1,
            'buy_btc_counter' => 0,
            'sell_eth_counter' => 0,
            'sell_btc_counter' => 1,
        ], $result);

        Log::shouldHaveReceived('info')->with('buy ETH Counter : 1');
        Log::shouldHaveReceived('info')->with('sell BTC Counter : 1');
    }
}

<?php

use App\Services\PriceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/fetch-prices', function (PriceService $priceService) {
    $priceService->fetchAndStorePrices();
    return 'Prices fetched and stored successfully!';
});
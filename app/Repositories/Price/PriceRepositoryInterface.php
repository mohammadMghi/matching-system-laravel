<?php

namespace App\Repositories\Price;

interface PriceRepositoryInterface
{
    public function store(string $pair, float $price): void;

    public function getLatest(string $pair): ?float;
}

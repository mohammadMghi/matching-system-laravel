<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('run:every-second', function () {
    while (true) {
        Artisan::call('prices:fetch');
        Artisan::call('orders:match');
        sleep(1); 
    }
})->describe('Fetch prices and match orders every 1 second');
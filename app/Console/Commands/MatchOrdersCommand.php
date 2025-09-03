<?php

namespace App\Console\Commands;

use App\Services\MatchingService;
use Illuminate\Console\Command;

class MatchOrdersCommand extends Command
{
    protected $signature = 'orders:match';
    protected $description = 'Match open orders';

    protected $engine;

    public function __construct(MatchingService $engine)
    {
        parent::__construct();
        $this->engine = $engine;
    }

    public function handle()
    {
        $matched = json_encode($this->engine->match());
        $this->info("Matched {$matched} orders at " . now());
    }
}

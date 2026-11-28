<?php

namespace App\Jobs;

use App\Services\WpApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WpProductUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stockData;

    /**
     * Create a new job instance.
     */
    public function __construct($stockData)
    {
        $this->stockData = $stockData;
    }

    /**
     * Execute the job.
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $wpApiService = new WpApiService();
        $wpApiService->updateProduct($this->stockData);
    }
}

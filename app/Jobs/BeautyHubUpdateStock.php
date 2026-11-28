<?php

namespace App\Jobs;

use App\Services\BeautyHubApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BeautyHubUpdateStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stockData;

    /**
     * Create a new job instance.
     */
    public function __construct(array $stockData)
    {
        $this->stockData = $stockData;
    }

    /**
     * Execute the job.
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $beautyhubApiService = new BeautyHubApiService();
        $beautyhubApiService->updateProductStock($this->stockData);
    }
}

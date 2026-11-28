<?php

namespace App\Livewire\Pulse;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\View;
use Laravel\Pulse\Livewire\Card;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\Url;

#[Lazy]
class ExceptionsByApp extends Card
{
    #[Url(as: 'exceptions-by-app')]
    public string $orderBy = 'count';

    public function render(): Renderable
    {
        [$data, $time, $runAt] = $this->remember(
            fn () => $this->aggregate(
                'exception_by_app',
                ['max', 'count'],
                match ($this->orderBy) {
                    'latest' => 'max',
                    default => 'count'
                },
            )->map(function ($row) {
                return (object) [
                    'app' => $row->key,
                    'latest' => CarbonImmutable::createFromTimestamp($row->max),
                    'count' => $row->count,
                ];
            }),
            $this->orderBy
        );

        return View::make('livewire.pulse.exceptions-by-app', [
            'time' => $time,
            'runAt' => $runAt,
            'data' => $data,
        ]);
    }
}

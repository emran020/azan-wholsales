<?php

namespace App\Livewire\Pulse;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\View;
use Laravel\Pulse\Livewire\Card;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\Url;

#[Lazy]
class AppExceptions extends Card
{
    #[Url(as: 'app-exceptions')]
    public string $orderBy = 'count';

    public function render(): Renderable
    {
        [$data, $time, $runAt] = $this->remember(
            fn () => $this->aggregate(
                'app_exception',
                ['max', 'count'],
                match ($this->orderBy) {
                    'latest' => 'max',
                    default => 'count'
                },
            )->map(function ($row) {
                [$app, $class, $location] = json_decode($row->key, flags: JSON_THROW_ON_ERROR);

                return (object) [
                    'app' => $app,
                    'class' => $class,
                    'location' => $location,
                    'latest' => CarbonImmutable::createFromTimestamp($row->max),
                    'count' => $row->count,
                ];
            }),
            $this->orderBy
        );

        return View::make('livewire.pulse.app-exceptions', [
            'time' => $time,
            'runAt' => $runAt,
            'data' => $data,
        ]);
    }
}

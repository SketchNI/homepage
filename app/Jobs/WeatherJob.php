<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class WeatherJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.open_weather.key');
    }

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    public function handle(): array
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => 'Portadown,GB',
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'en',
        ]);

        $response->throw();

        cache()->put('weather', $response->json(), now()->addHour());

        return cache('weather');
    }
}

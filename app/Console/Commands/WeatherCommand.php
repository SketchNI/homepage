<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class WeatherCommand extends Command implements ShouldQueue
{
    protected $signature = 'weather';

    protected $description = 'Get the weather from OpenWeatherMap';

    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.open_weather.key');
        parent::__construct();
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

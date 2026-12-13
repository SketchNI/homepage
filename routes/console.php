<?php

use App\Jobs\WeatherJob;
use Illuminate\Support\Facades\Artisan;

Schedule::job(new WeatherJob)
    ->description('Update the cached weather data')
    ->everyFiveMinutes();

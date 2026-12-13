<?php

use Illuminate\Support\Facades\Artisan;

Schedule::call(fn () => Artisan::call('weather'))
    ->description('Update the cached weather data')
    ->everyFifteenMinutes();

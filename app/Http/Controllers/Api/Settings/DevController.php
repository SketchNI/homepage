<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Settings\SettingsRequest;
use App\Http\Resources\SettingsResource;
use App\Models\Settings;

class DevController extends Controller
{
    public function __invoke(SettingsRequest $request): SettingsResource
    {
        return SettingsResource::make(
            Settings::updateOrCreate([
                'key' => 'dev',
                'user_id' => auth()->id(),
            ],
                [
                    'value' => (bool)$request->dev,
                ])
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Settings\SettingsRequest;
use App\Http\Resources\SettingsResource;
use App\Models\Settings;

class ThemeController extends Controller
{
    public function __invoke(SettingsRequest $request): SettingsResource|null
    {
        if ($request->theme === 'auto') {
            Settings::where('key', 'theme')->where('user_id', auth()->id())->delete();

            return null;
        }

        return SettingsResource::make(
            Settings::updateOrCreate([
                'key' => 'theme',
                'user_id' => auth()->id(),
            ],
                [
                    'value' => $request->theme,
                ])
        );
    }
}

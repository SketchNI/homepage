<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Settings\SettingsRequest;
use App\Models\Link;
use App\Models\Settings;
use Illuminate\Http\JsonResponse;

class LinkController extends Controller
{
    public function create(SettingsRequest $request): JsonResponse
    {
        $setting = Settings::firstOrNew([
            'user_id' => $request->user_id,
            'key' => 'exclude_links',
        ]);

        $excluded = json_decode($setting->value ?? '[]', true);

        $excluded[] = (int) $request->input('excluded_link');
        $excluded = array_unique($excluded);

        $setting->value = json_encode(array_unique($excluded));

        if ($setting->save()) {
            return response()->json(['message' => 'Link hidden successfully', 'type' => 'success']);
        }

        return response()->json(['message' => 'Failed to hide link', 'type' => 'error'], 500);
    }

    public function destroy(Link $link)
    {
        $setting = auth()->user()->settings()
            ->where('key', 'exclude_links')
            ->first();

        if (!$setting) {
            return back();
        }

        $excluded = json_decode($setting->value ?? '[]', true) ?? [];

        $excluded = array_values(
            array_filter($excluded, fn ($id) => (int) $id !== $link->id)
        );

        $setting->value = json_encode($excluded);
        if ($setting->save()) {
            return response()->json(['message' => 'Link unhidden successfully', 'type' => 'success']);
        }

        return response()->json(['message' => 'Failed to unhide link', 'type' => 'error'], 500);
    }
}

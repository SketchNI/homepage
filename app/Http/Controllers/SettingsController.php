<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SettingsRequest;
use App\Http\Resources\SettingsResource;
use App\Models\Settings;

class SettingsController extends Controller
{
    public function index()
    {
        return SettingsResource::collection(Settings::all());
    }

    public function store(SettingsRequest $request)
    {
        return new SettingsResource(Settings::create($request->validated()));
    }

    public function show(Settings $settings)
    {
        return new SettingsResource($settings);
    }

    public function update(SettingsRequest $request, Settings $settings)
    {
        $settings->update($request->validated());

        return new SettingsResource($settings);
    }

    public function destroy(Settings $settings)
    {
        $settings->delete();

        return response()->json();
    }
}

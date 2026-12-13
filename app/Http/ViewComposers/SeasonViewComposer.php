<?php

namespace App\Http\ViewComposers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeasonViewComposer
{
    public function compose(View $view): void
    {
        $season = $this->season();

        $view->with([
            'season' => $season,
            'color' => $this->color($season),
        ]);
    }

    private function season(): string
    {
        return Auth::check()
            ? DB::table('settings')
            ->where('user_id', Auth::id())
            ->where('key', 'theme')
            ->value('value') ?? $this->defaultSeason()
            : $this->defaultSeason();
    }

    private function defaultSeason(): string
    {
        return match (now()->month) {
            3, 4, 5 => 'spring',
            6, 7, 8 => 'summer',
            9, 10, 11 => 'autumn',
            default => 'winter',
        };
    }

    private function color(string $season): string
    {
        return match ($season) {
            'spring' => '#00a63e99',
            'summer' => '#51a2ff99',
            'autumn' => '#ffae5199',
            default => '#ffffff99',
        };
    }
}

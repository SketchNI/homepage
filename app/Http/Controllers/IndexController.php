<?php

namespace App\Http\Controllers;

use App\Http\Resources\LinkResource;
use App\Models\Link;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Response;

class IndexController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        if(!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        $settings = $user->settings()
            ->whereIn('key', ['theme', 'search', 'dev', 'mail'])
            ->pluck('value', 'key');

        $theme = $settings->get('theme', $this->theme());
        $search = $settings->get('search', 'google');
        $mail = $settings->get('mail', true);
        $dev = $settings->get('dev', true);

        $excludedLinks = json_decode(
            $user->settings()->where('user_id', auth()->id())
                ->where('key', 'exclude_links')
                ->value('value') ?? '[]',
            true
        );

        $excluded = Link::whereIn('id', $excludedLinks)->get();

        $links = LinkResource::collection(
            Link::whereNotIn('id', $excludedLinks)->get()
        )
            ->collection
            ->groupBy('type')
            ->map(fn($links) => LinkResource::collection($links)->resolve());

        $weather = cache('weather');

        return inertia('Index', [
            'links' => $links,
            'theme' => [
                'option' => $theme,
                'value' => Str::title($theme),
            ],
            'search' => [
                'option' => $search,
                'value' => Str::title($search),
            ],
            'weather' => $weather,
            'mail' => (bool) $mail,
            'dev' => (bool) $dev,
            'excluded' => $excluded,
        ]);
    }

    public function loginByIp(Request $request): RedirectResponse
    {
        $user = User::firstOrCreate(
            ['ip' => request()->ip()],
            ['name' => 'User'],
        );

        auth()->login($user->fresh(), remember: true);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    private function theme(): string
    {
        return match (now()->month) {
            3, 4, 5 => 'spring',
            6, 7, 8 => 'summer',
            9, 10, 11 => 'autumn',
            default => 'winter',
        };
    }
}

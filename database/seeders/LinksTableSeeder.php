<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinksTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('links')->upsert([
            [
                'name' => 'BBC News',
                'url' => 'https://bbc.co.uk/news',
                'icon' => 'assets/bbc.svg',
                'type' => 'default',
            ],
            [
                'name' => 'YouTube',
                'url' => 'https://youtube.com/',
                'icon' => 'assets/youtube.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Plex',
                'url' => 'https://plex.jinjo.lan',
                'icon' => 'assets/plex.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Google',
                'url' => 'https://google.co.uk',
                'icon' => 'assets/google.svg',
                'type' => 'default',
            ],
            [
                'name' => 'BlueSky',
                'url' => 'https://bsky.app',
                'icon' => 'assets/bluesky.svg',
                'type' => 'default',
            ],
            [
                'name' => 'GitHub',
                'url' => 'https://github.com',
                'icon' => 'assets/github.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Sky News',
                'url' => 'https://news.sky.com',
                'icon' => 'assets/skynews.png',
                'type' => 'default',
            ],
            [
                'name' => 'Amazon',
                'url' => 'https://amazon.co.uk',
                'icon' => 'assets/amazon.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Wikipedia',
                'url' => 'https://en.wikipedia.org/wiki/Main_Page',
                'icon' => 'assets/wikipedia.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Steam',
                'url' => 'https://store.steampowered.com',
                'icon' => 'assets/steam.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Laracasts',
                'url' => 'https://laracasts.com',
                'icon' => 'assets/laracasts.png',
                'type' => 'default',
            ],
            [
                'name' => 'Science News',
                'url' => 'https://www.sciencenews.org/',
                'icon' => 'assets/sciencenews.webp',
                'type' => 'default',
            ],
            [
                'name' => 'Instagram',
                'url' => 'https://www.instagram.com/',
                'icon' => 'assets/instagram.png',
                'type' => 'default',
            ],
            [
                'name' => 'Facebook',
                'url' => 'https://www.facebook.com/',
                'icon' => 'assets/facebook.png',
                'type' => 'default',
            ],
            [
                'name' => 'The Verge',
                'url' => 'https://www.theverge.com/',
                'icon' => 'assets/theverge.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Wired',
                'url' => 'https://www.wired.com/',
                'icon' => 'assets/wired-vector-logo.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Threads',
                'url' => 'https://threads.com',
                'icon' => 'assets/threads.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Outlook',
                'url' => 'https://outlook.com',
                'icon' => 'assets/outlook.svg',
                'type' => 'default',
            ],
            [
                'name' => 'GMail',
                'url' => 'https://gmail.com',
                'icon' => 'assets/gmail.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Freeburn',
                'url' => 'https://freeburn.uk',
                'icon' => 'assets/rainloop.png',
                'type' => 'default',
            ],
            [
                'name' => 'Packagist',
                'url' => 'https://packagist.org',
                'icon' => 'assets/packagist.png',
                'type' => 'default',
            ],
            [
                'name' => 'NPM',
                'url' => 'https://npmjs.com',
                'icon' => 'assets/npm.svg',
                'type' => 'default',
            ],
            [
                'name' => 'Portainer',
                'url' => 'https://port.jinjo.lan',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Cockpit',
                'url' => 'https://cockpit.jinjo.lan',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Billing',
                'url' => 'https://billing.sketchni.uk',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Immich',
                'url' => 'https://img.sketchni.uk/',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'CRM',
                'url' => 'https://crm.sketchni.uk',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Navidrome',
                'url' => 'https://muse.sketchni.uk',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Wiki',
                'url' => 'https://wiki.sketchni.uk',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Mailpit',
                'url' => 'https://mailpit.jinjo.lan/',
                'icon' => null,
                'type' => 'dev',
            ],
            [
                'name' => 'Madhouse',
                'url' => 'https://panel.madhouseminers.com',
                'icon' => null,
                'type' => 'dev',
            ],
        ], uniqueBy: ['name'], update: ['url', 'icon']);
    }
}

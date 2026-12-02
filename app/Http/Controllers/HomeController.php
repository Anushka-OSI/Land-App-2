<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Minister;
use App\Models\News;
use App\Models\RegionalOffice;
use App\Support\HeadOfficeDetails;
use App\Support\OfficeLocations;

class HomeController extends Controller
{
    public function index()
    {
        // Statistics Data
        $stats = [
            ['value' => 2800000, 'label' => __('Land Parcels Registered'), 'icon' => 'map', 'suffix' => '+'],
            ['value' => 25, 'label' => __('Districts Covered'), 'icon' => 'globe', 'suffix' => ''],
            ['value' => 26, 'label' => __('Years of Service'), 'icon' => 'calendar', 'suffix' => '+'],
        ];

        // Language to read news / events in (the site language, or ?read=…)
        $lang = NewsController::contentLanguage(request());

        $newsItem = fn (News $n) => [
            'title' => $n->t('title', $lang),
            'excerpt' => $n->t('excerpt', $lang),
            'date' => $n->published_at,
            'language' => $n->displayLanguage($lang),
            'url' => route('news.show', $n),
        ];

        // Hero – the 5 newest Announcements (Admin → News & Announcements, type "Announcement")
        $announcements = News::published()->announcements()->take(5)->get()->map($newsItem);

        // Two columns: the 5 newest News items and the 5 newest Events (with a photo when there is one)
        $latestNews = News::published()->newsOnly()->take(5)->get()->map($newsItem);

        $latestEvents = Event::published()->with('images')->take(5)->get()->map(function (Event $e) use ($lang) {
            $shown = $e->displayLanguage($lang);

            return [
                'title' => $e->t('title', $lang),
                'excerpt' => $e->t('excerpt', $lang),
                'date' => $e->event_date,
                'language' => $shown,
                'url' => route('events.show', $e),
                // Photos belong to one language – prefer the language shown, else any photo
                'image' => ($e->imagesFor($shown)->first() ?? $e->images->first())?->url,
            ];
        });

        // Our Ministers – the first 4 shown ministers, top to bottom by display order (Admin → Ministers)
        $ministers = Minister::published()->take(Minister::HOMEPAGE_LIMIT)->get();

        // Office map – every office the admin has placed on the map, plus the office counts
        $officeMap = [
            'offices' => OfficeLocations::all(),
            'headCount' => HeadOfficeDetails::text('name', 'en') ? 1 : 0,
            'regionalCount' => RegionalOffice::published()->count(),
        ];

        // Top Performing Regional Offices – the first 6 names in rank order (config('site.leaderboard'), sample names for now)
        $board = config('site.leaderboard', []);
        $leaderboard = collect($board['offices'] ?? [])
            ->filter()
            ->take(6)
            ->values()
            ->map(fn ($name, $i) => ['name' => $name, 'rank' => $i + 1]);
        $leaderboardMeta = ['sample' => (bool) ($board['sample'] ?? false), 'period' => $board['period'] ?? ''];

        return view('home', compact('stats', 'ministers', 'announcements', 'latestNews', 'latestEvents', 'officeMap', 'leaderboard', 'leaderboardMeta'));
    }
}

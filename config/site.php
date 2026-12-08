<?php

/*
|--------------------------------------------------------------------------
| Site identity
|--------------------------------------------------------------------------
| One place for the logo, the department name and other site-wide values.
|
| To replace the logo: put the new file in public/images/ and change the
| `logo` line below (paths are relative to /public). Every page uses
| <x-site-logo />, so nothing else needs to change. Any shape works – the
| logo is fitted into a fixed-height box.
|
| Phone / email / address are NOT set here: they come from
| Admin → Head Office → Office details (App\Support\HeadOfficeDetails).
*/

return [

    'name' => 'Department of Land Title Settlement',

    // Main logo (wide lockup: national emblem, department emblem, name in SI / TA / EN).
    'logo' => 'images/janani logo.jpeg',

    // Logo for dark backgrounds (footer). When null, `logo` is shown on a white chip.
    'logo_white' => null,

    // Square department emblem for small spaces (admin panel, language gate, favicon).
    'emblem' => 'images/landTitle.jpg',

    // Homepage hero background. A path under /public (e.g. 'images/hero.jpg') or a full URL.
    // TODO: replace with the department's own land / landscape photo.
    'hero_image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1920&q=80',

    // Background of the "Right to Information" card under Popular Services on the homepage.
    // A path under /public (e.g. 'images/rti.jpg') or a full URL.
    'rti_image' => 'images/rti.jpg',

    // "How it works" on Services → Title Registration – a short version of that page's procedure
    // (the full 7 steps follow it on the same page). Icons: components/icon.blade.php.
    'process' => [
        ['title' => 'Area Gazetted', 'description' => 'The area is declared for title registration.', 'icon' => 'speakerphone'],
        ['title' => 'Cadastral Survey', 'description' => 'Every land parcel is surveyed and mapped.', 'icon' => 'map'],
        ['title' => 'Claims & Investigation', 'description' => 'Claimants submit claims; officers verify them.', 'icon' => 'search'],
        ['title' => 'Title Determination', 'description' => 'The title is decided and published in the Gazette.', 'icon' => 'clipboard-check'],
        ['title' => 'Certification', 'description' => 'A state-guaranteed title certificate is issued.', 'icon' => 'shield-check'],
    ],

    // Homepage "Top Performing Regional Offices" leaderboard (under the office map):
    // office names in rank order – the first 3 on the podium, the next 3 in the list below.
    // TODO: SAMPLE NAMES for the design only – replace with the real ranking (later from the admin panel).
    // While 'sample' is true the section shows a "Sample data" label so nobody takes the ranking as real.
    'leaderboard' => [
        'sample' => true,
        'period' => '2026',
        'offices' => [
            'Gampaha District Office',
            'Kurunegala District Office',
            'Kandy District Office',
            'Galle District Office',
            'Anuradhapura District Office',
            'Ratnapura District Office',
        ],
    ],

    // Social media links in the footer: Admin → Social Media (App\Support\SocialLinks).

];

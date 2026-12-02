<?php

/*
|--------------------------------------------------------------------------
| Popular Services tiles (homepage)
|--------------------------------------------------------------------------
| Add, remove or reorder items here – the homepage grid updates by itself.
|
|   title        2–4 words (English; translated with __() via lang/si.json, lang/ta.json)
|   description  one line
|   icon         a name from resources/views/components/icon.blade.php
|   color        teal | amber | terracotta | slate | plum | leaf
|   route        a named route (a tile whose route does not exist is hidden)
|   url          use instead of `route` for an external link
|   dialog       use instead of `route` to open a pop-up on the homepage (the <dialog> id)
|   image        optional background photo, a path under /public including the folder,
|                e.g. 'images/bimsaviya.jpg'; the text turns white over a light dark shade
|
| (Named service-tiles.php because config/services.php is Laravel's file
|  for third-party API credentials.)
*/

return [

    [
        'title' => 'Bimsaviya / Title Registration',
        'description' => 'A secure, state-guaranteed title for your land.',
        'icon' => 'document-text',
        'color' => 'teal',
        'route' => 'services.title-registration',

    ],
    [
        'title' => 'Land Settlement Information',
        'description' => 'Settling state and private land ownership.',
        'icon' => 'globe',
        'color' => 'leaf',
        'route' => 'services.land-registration',


    ],
    [
        'title' => 'Bimsaviya Status Tracking',
        'description' => 'Track your title by plan details or NIC.',
        'icon' => 'search',
        'color' => 'amber',
        'route' => 'find',

    ],
    [
        'title' => 'Land Extent Converter',
        'description' => 'Acres, roods & perches to hectares.',
        'icon' => 'calculator',
        'color' => 'plum',
        'dialog' => 'land-converter', // opens a pop-up on the homepage (components/land-converter)


    ],
    [
        'title' => 'Download Forms',
        'description' => 'Application forms and guidelines.',
        'icon' => 'download',
        'color' => 'slate',
        'route' => 'downloads',
    ],
    [
        'title' => 'News & Notices',
        'description' => 'Latest announcements from the department.',
        'icon' => 'speakerphone',
        'color' => 'terracotta',
        'route' => 'news',
    ],
    [
        'title' => 'Inquiries & Complaints',
        'description' => 'Send us a question or a complaint.',
        'icon' => 'chat',
        'color' => 'teal',
        'route' => 'contact.inquiry',
    ],
    [
        'title' => 'Regional Offices',
        'description' => 'Find the office nearest to you.',
        'icon' => 'location-marker',
        'color' => 'leaf',
        'route' => 'contact.regional-office',
    ],
    [
        'title' => 'Frequently Asked Questions',
        'description' => 'Quick answers to common questions.',
        'icon' => 'question-mark-circle',
        'color' => 'amber',
        'route' => 'faq',
    ],

];

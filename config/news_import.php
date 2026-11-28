<?php

return [
    // Imported items go live immediately; set false to review them in /admin/berita first.
    'auto_publish' => env('NEWS_IMPORT_AUTO_PUBLISH', true),

    // Ignore items older than this many days.
    'max_age_days' => env('NEWS_IMPORT_MAX_AGE_DAYS', 365),

    'feeds' => [
        [
            'name' => 'Situs Resmi SMANSA',
            'type' => 'school',
            'url' => 'https://sman1mojokerto.sch.id/feed/',
        ],
        [
            'name' => 'Google News',
            'type' => 'aggregator',
            'url' => 'https://news.google.com/rss/search?q='.urlencode('"SMAN 1 Kota Mojokerto" OR "SMAN 1 Mojokerto" OR "SMA Negeri 1 Mojokerto" OR "Smansa Mojokerto"').'&hl=id&gl=ID&ceid=ID:id',
        ],
    ],

    // Aggregator titles must mention the school...
    'must_match' => '/\b(SMAN?|SMA\s+Negeri)\s*(1|Satu)\s+(Kota\s+)?Mojokerto\b|\bSmansa\s+(Kota\s+)?Mojokerto\b/i',

    // ...and must not be about a same-named school in Kabupaten Mojokerto or a directory page.
    'exclude' => '/\b(Sooko|Puri|Bangsal|Trawas|Gondang|Ngoro|Mojosari|Jetis|Dawarblandong|Kemlagi|Pacet|Gedeg|Mojoanyar|Kutorejo|Dlanggu|Pungging|Jatirejo|Trowulan|Mojokerto\s+Profile)\b|\bProfile\s*-\s*DBL/i',

    // Headlines already covered by a curated story (same event, different outlet).
    'skip_titles' => [
        'Keren! Dancer SMAN 1 Mojokerto di DBL Ternyata Atlet Peraih Medali Lempar Cakram',
    ],
];

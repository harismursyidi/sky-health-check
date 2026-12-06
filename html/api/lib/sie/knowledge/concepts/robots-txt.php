<?php
/**
 * Knowledge concept: robots.txt
 */

return [
    'id' => 'robots_txt',
    'name' => 'robots.txt',
    'category' => 'crawlability',

    'purpose' =>
        'Tells search engine crawlers which parts of the site they may or may not crawl, and where to find the sitemap.',

    'dependencies' => [],

    'benefits' => [
        'Guides crawler budget toward pages that matter and away from admin or duplicate content',
        'Points crawlers directly to the sitemap for faster, more complete indexing',
    ],

    'threats_prevented' => ['crawl_budget_waste', 'unintended_indexing_of_private_paths'],

    'related_technologies' => ['sitemap_xml', 'meta_robots_tag'],

    'common_misconfigurations' => [
        'File missing entirely, leaving crawlers to guess',
        'Disallow: / left in from staging, blocking the entire production site',
        'No Sitemap directive pointing crawlers to sitemap.xml',
    ],

    'recommendations' => [
        'default'    => 'Add a robots.txt at /robots.txt with sensible Disallow rules and a Sitemap directive.',
        'cloudflare' => 'robots.txt is served by your origin, not Cloudflare — add or edit the file at the server or application layer.',
        'nginx'      => 'Serve a static /robots.txt file from the web root.',
        'apache'     => 'Serve a static /robots.txt file from the web root.',
        'wordpress'  => 'Most SEO plugins (Yoast, Rank Math, etc.) let you edit robots.txt directly from the dashboard.',
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developers.google.com/search/docs/crawling-indexing/robots/intro',
    ],

    'relationships' => [],
];

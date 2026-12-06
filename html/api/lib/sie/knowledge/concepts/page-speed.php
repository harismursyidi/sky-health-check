<?php
/**
 * Knowledge concept: Page speed
 */

return [
    'id' => 'page_speed',
    'name' => 'Page Load Speed',
    'category' => 'performance',

    'purpose' =>
        'Measures how quickly the server responds and the page finishes loading — a slow response affects real visitors and search ranking alike.',

    'dependencies' => [],

    'benefits' => [
        'Faster sites retain more visitors and convert better',
        'Page speed is a known search-ranking signal',
    ],

    'threats_prevented' => ['visitor_abandonment', 'poor_search_ranking'],

    'related_technologies' => ['caching', 'cdn', 'image_optimization'],

    'common_misconfigurations' => [
        'No caching headers, forcing full re-fetch on every visit',
        'Unoptimized images or render-blocking scripts in the critical path',
        'Server under-provisioned for current traffic',
    ],

    'recommendations' => [
        'default'    => 'Enable caching, compress responses, and reduce render-blocking resources to bring load time under one second.',
        'cloudflare' => 'Enable caching rules, Auto Minify, and Brotli compression under Speed in the Cloudflare dashboard.',
        'nginx'      => 'Enable gzip/brotli compression and set far-future cache headers for static assets.',
        'apache'     => 'Enable mod_deflate/mod_brotli and set cache-control headers via mod_expires.',
        'wordpress'  => 'Use a caching plugin (WP Rocket, W3 Total Cache, etc.) and an image-optimization plugin.',
    ],

    'severity_influence' => 'medium',
    'effort' => 'moderate',

    'prerequisites' => [],

    'references' => [
        'https://web.dev/articles/vitals',
    ],

    'relationships' => [],
];

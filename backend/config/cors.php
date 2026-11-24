<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    // Only the storefront sites listed in FRONTEND_URLS (.env) may call the API from a browser.
    // FRONTEND_URLS plus the site's own address (APP_URL), each also with and without "www." — the shop opens on both,
    // and a missing twin makes the browser block the storefront's calls (the "We'll be right back" page).
    'allowed_origins' => (function () {
        $listed = array_filter(array_map('trim', explode(',', (string) env('FRONTEND_URLS'))));
        $app = parse_url((string) env('APP_URL'));
        if (! empty($app['host'])) {
            $listed[] = ($app['scheme'] ?? 'https').'://'.$app['host'].(isset($app['port']) ? ':'.$app['port'] : '');
        }
        $out = [];
        foreach ($listed as $origin) {
            $out[] = rtrim($origin, '/');
            $p = parse_url($origin);
            $host = $p['host'] ?? '';
            // Only real domain names get a twin (not localhost or an IP address).
            if (substr_count($host, '.') >= 1 && ! filter_var($host, FILTER_VALIDATE_IP)) {
                $twin = str_starts_with($host, 'www.') ? substr($host, 4) : 'www.'.$host;
                $out[] = ($p['scheme'] ?? 'https').'://'.$twin.(isset($p['port']) ? ':'.$p['port'] : '');
            }
        }

        return array_values(array_unique($out));
    })(),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 3600,

    'supports_credentials' => false,

];

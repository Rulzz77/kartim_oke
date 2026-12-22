<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

class TrustHosts extends Middleware
{
    /**
     * Get the exact hostnames trusted by this application.
     *
     * The production host is derived from APP_URL. Local development also
     * supports Laravel's common localhost and loopback addresses.
     *
     * @return array<int, string>
     */
    public function hosts(): array
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        $hosts = $host ? ['^'.preg_quote($host, '/').'$'] : [];

        if (app()->environment('local') || app()->environment('testing')) {
            $hosts[] = '^localhost$';
            $hosts[] = '^127\.0\.0\.1$';
            $hosts[] = '^\[?::1\]?$';
        }

        return array_values(array_unique($hosts));
    }
}

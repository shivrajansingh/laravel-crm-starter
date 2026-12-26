<?php

namespace App\Http\Middleware;

use Closure;

class NormalizeUserAgent
{
    /**
     * Ensure every request has a User-Agent so activity logging never fails.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (empty($_SERVER['HTTP_USER_AGENT'])) {
            $default = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
            $_SERVER['HTTP_USER_AGENT'] = $default;
            $request->headers->set('User-Agent', $default);
        }

        return $next($request);
    }
}

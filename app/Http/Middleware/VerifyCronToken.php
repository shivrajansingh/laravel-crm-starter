<?php

namespace App\Http\Middleware;

use Closure;

class VerifyCronToken
{
    /**
     * Only allow scheduled jobs that present the shared cron token.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $expected = (string) config('cron.token');

        if ($expected === '') {
            abort(403, 'Cron token is not configured.');
        }

        $provided = (string) ($request->header('X-Cron-Token') ?: $request->input('token', ''));

        if ($provided === '' || !hash_equals($expected, $provided)) {
            abort(403, 'Invalid cron token.');
        }

        return $next($request);
    }
}

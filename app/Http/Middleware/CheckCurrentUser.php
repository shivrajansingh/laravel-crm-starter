<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckCurrentUser
{
    /**
     * Only allow the authenticated user to act on their own profile routes.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        $route = $request->route();
        $param = null;

        if ($route !== null) {
            foreach (['username', 'profile', 'id'] as $key) {
                if ($route->hasParameter($key)) {
                    $param = $route->parameter($key);
                    break;
                }
            }
        }

        if ($param !== null && !$user->hasRole('admin')) {
            $target = null;

            if (is_numeric($param)) {
                $target = User::find((int) $param);
            }

            if ($target === null) {
                $target = User::where('name', (string) $param)->first();
            }

            if ($target === null || (int) $target->id !== (int) $user->id) {
                abort(403, 'Unauthorized action.');
            }
        }

        return $next($request);
    }
}

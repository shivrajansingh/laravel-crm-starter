<?php

namespace App\Traits;

class CaptureIpTrait
{
    /**
     * Best-effort client IP for audit columns.
     *
     * @return string
     */
    public function getClientIp()
    {
        $ip = request()->ip();

        if (!empty($ip)) {
            return $ip;
        }

        if (!empty($_SERVER['REMOTE_ADDR'])) {
            return $_SERVER['REMOTE_ADDR'];
        }

        return config('settings.nullIpAddress', '127.0.0.1');
    }
}

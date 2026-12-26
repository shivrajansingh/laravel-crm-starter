<?php

namespace App\Traits;

use Illuminate\Support\Facades\Input;
use ReCaptcha\ReCaptcha;

trait CaptchaTrait
{
    /**
     * Verify the reCAPTCHA response when reCAPTCHA is enabled.
     *
     * @return bool
     */
    public function captchaCheck()
    {
        if (!config('settings.reCaptchStatus')) {
            return true;
        }

        $response = Input::get('g-recaptcha-response');
        $remoteip = request()->ip() ?: ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $secret = config('settings.reCaptchSecret');

        if (empty($secret) || $secret === 'YOURGOOGLECAPTCHAsecretHERE') {
            return false;
        }

        $recaptcha = new ReCaptcha($secret);
        $resp = $recaptcha->verify($response, $remoteip);

        return (bool) $resp->isSuccess();
    }
}

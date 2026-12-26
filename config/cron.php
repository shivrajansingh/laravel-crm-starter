<?php

return [

    /*
     * Shared secret required by the /sentinel cron endpoints.
     * Send it as the `token` query parameter or the `X-Cron-Token` header.
     * When left empty every cron endpoint returns 403.
     */
    'token' => env('CRON_TOKEN', ''),

];

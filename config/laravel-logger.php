<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Database Settings
    |--------------------------------------------------------------------------
    */

    'loggerDatabaseConnection'  => env('LARAVEL_LOGGER_DATABASE_CONNECTION', env('DB_CONNECTION', 'mysql')),
    'loggerDatabaseTable'       => env('LARAVEL_LOGGER_DATABASE_TABLE', 'laravel_logger_activity'),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Roles Settings - (laravel roles not required if false)
    |--------------------------------------------------------------------------
    */

    'rolesEnabled'   => env('LARAVEL_LOGGER_ROLES_ENABLED', true),
    'rolesMiddlware' => env('LARAVEL_LOGGER_ROLES_MIDDLWARE', 'role:admin'),

    /*
    |--------------------------------------------------------------------------
    | Enable/Disable Laravel Logger Middleware
    |--------------------------------------------------------------------------
    */

    'loggerMiddlewareEnabled'   => env('LARAVEL_LOGGER_MIDDLEWARE_ENABLED', true),
    'loggerMiddlewareExcept'    => array_filter(explode(',', trim((string) env('LARAVEL_LOGGER_MIDDLEWARE_EXCEPT', '')))),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Authentication Listeners Enable/Disable
    |--------------------------------------------------------------------------
    */

    'logAllAuthEvents'      => false,
    'logAuthAttempts'       => false,
    'logFailedAuthAttempts' => true,
    'logLockOut'            => true,
    'logPasswordReset'      => true,
    'logSuccessfulLogin'    => true,
    'logSuccessfulLogout'   => true,

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Search Enable/Disable
    |--------------------------------------------------------------------------
    */

    'enableSearch'      => env('LARAVEL_LOGGER_ENABLE_SEARCH', 'false'),
    'searchFields'      => env('LARAVEL_LOGGER_SEARCH_FIELDS', 'description,user,method,route,ip'),

    /*
    |--------------------------------------------------------------------------
    | Laravel Default User Model
    |--------------------------------------------------------------------------
    */

    'defaultUserModel' => env('LARAVEL_LOGGER_USER_MODEL', 'App\Models\User'),

    /*
    |--------------------------------------------------------------------------
    | Disable automatic Laravel Logger routes
    |--------------------------------------------------------------------------
    */

    'disableRoutes' => env('LARAVEL_LOGGER_DISABLE_ROUTES', false),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Pagination Settings
    |--------------------------------------------------------------------------
    */

    'loggerPaginationEnabled'  => env('LARAVEL_LOGGER_PAGINATION_ENABLED', true),
    'loggerPaginationPerPage'  => env('LARAVEL_LOGGER_PAGINATION_PER_PAGE', 25),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Datatables Settings
    |--------------------------------------------------------------------------
    */

    'loggerDatatables'          => env('LARAVEL_LOGGER_DATATABLES_ENABLED', false),
    'loggerDatatablesCSScdn'    => 'https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css',
    'loggerDatatablesJScdn'     => 'https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js',
    'loggerDatatablesJSVendorCdn'=> 'https://cdn.datatables.net/1.10.15/js/dataTables.bootstrap.min.js',

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Dashboard Settings
    |--------------------------------------------------------------------------
    */

    'enableSubMenu'     => env('LARAVEL_LOGGER_DASHBOARD_MENU_ENABLED', true),
    'enableDrillDown'   => env('LARAVEL_LOGGER_DASHBOARD_DRILLABLE', true),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Failed to Log Settings
    |--------------------------------------------------------------------------
    */

    'logDBActivityLogFailuresToFile' => env('LARAVEL_LOGGER_LOG_RECORD_FAILURES_TO_FILE', true),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Flash Messages
    |--------------------------------------------------------------------------
    */

    'enablePackageFlashMessageBlade' => env('LARAVEL_LOGGER_FLASH_MESSAGE_BLADE_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Blade settings
    |--------------------------------------------------------------------------
    */

    'loggerBladeExtended'    => env('LARAVEL_LOGGER_LAYOUT', 'layouts.app'),
    'bootstapVersion'        => env('LARAVEL_LOGGER_BOOTSTRAP_VERSION', '4'),
    'bootstrapCardClasses'   => '',
    'bladePlacement'         => env('LARAVEL_LOGGER_BLADE_PLACEMENT', 'yield'),
    'bladePlacementCss'      => env('LARAVEL_LOGGER_BLADE_PLACEMENT_CSS', 'template_linked_css'),
    'bladePlacementJs'       => env('LARAVEL_LOGGER_BLADE_PLACEMENT_JS', 'footer_scripts'),

    /*
    |--------------------------------------------------------------------------
    | Laravel Logger Dependencies
    |--------------------------------------------------------------------------
    */

    'enablejQueryCDN'       => env('LARAVEL_LOGGER_JQUERY_CDN_ENABLED', false),
    'JQueryCDN'             => env('LARAVEL_LOGGER_JQUERY_CDN_URL', 'https://code.jquery.com/jquery-3.2.1.slim.min.js'),
    'enableBootstrapCssCDN' => env('LARAVEL_LOGGER_BOOTSTRAP_CSS_CDN_ENABLED', false),
    'bootstrapCssCDN'       => env('LARAVEL_LOGGER_BOOTSTRAP_CSS_CDN_URL', 'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css'),
    'enableBootstrapJsCDN'  => env('LARAVEL_LOGGER_BOOTSTRAP_JS_CDN_ENABLED', false),
    'bootstrapJsCDN'        => env('LARAVEL_LOGGER_BOOTSTRAP_JS_CDN_URL', 'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'),
    'enablePopperJsCDN'     => env('LARAVEL_LOGGER_POPPER_JS_CDN_ENABLED', false),
    'popperJsCDN'           => env('LARAVEL_LOGGER_POPPER_JS_CDN_URL', 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js'),
    'enableFontAwesomeCDN'  => env('LARAVEL_LOGGER_FONT_AWESOME_CDN_ENABLED', false),
    'fontAwesomeCDN'        => env('LARAVEL_LOGGER_FONT_AWESOME_CDN_URL', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css'),

];

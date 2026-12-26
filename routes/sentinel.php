<?php

Route::group(['prefix' => 'sentinel', 'middleware' => ['auth', 'activated', 'activity', 'checkblocked']], function () {
    Route::get('/', 'SentinelController@index');
    Route::post('saveSetting', 'SentinelController@saveSetting')->middleware('role:admin')->name('saveSetting');
    Route::post('deleteSentinel', 'SentinelController@deleteSentinel')->middleware('role:admin')->name('deleteSentinel');
    Route::get('client-sentinel', 'ClientController@clientSentinel');
    Route::post('deleteClientSentinel', 'SentinelController@deleteClientSentinel')->middleware('role:admin')->name('deleteClientSentinel');
});

// Scheduled jobs. These endpoints require the CRON_TOKEN shared secret
// (sent as ?token=... or the X-Cron-Token header).
Route::group(['prefix' => 'sentinel', 'middleware' => ['cron.token']], function () {
    Route::get('add-cron-data/{frequency}', 'Cronjob@addCronData')->where('frequency', 'daily|weekly|monthly|oneoff');
    Route::get('send-mail', 'Cronjob@sendMail');
    Route::get('client-files', 'Cronjob@addClientCrondata');
    Route::get('client-reminder', 'Cronjob@sendClientMail');
});

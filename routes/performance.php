<?php

Route::group(['prefix' => 'performance', 'middleware' => ['auth', 'activated', 'activity', 'checkblocked']], function () {
    Route::get('', 'PerformanceController@index')->middleware('role:admin');
    Route::get('view/{id}', 'PerformanceController@view');
    Route::delete('delete/{id}', 'PerformanceController@delete')->middleware('role:admin')->name('delete_performance');
    Route::post('bulk-delete', 'PerformanceController@bulkDelete')->middleware('role:admin')->name('bulk_delete_performance');
    Route::get('create', 'PerformanceController@create');
    Route::post('store', 'PerformanceController@store')->name('store_performance');
    Route::post('performance-details', 'PerformanceController@performanceDetails')->name('performanceDetails');
});

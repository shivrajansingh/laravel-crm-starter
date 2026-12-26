<?php

Route::group(['prefix' => 'reference', 'middleware' => ['auth', 'activated', 'activity', 'checkblocked']], function () {
    Route::get('', 'ReferenceController@index')->middleware('role:admin');
    Route::get('view/{id}', 'ReferenceController@view');
    Route::delete('delete/{id}', 'ReferenceController@delete')->middleware('role:admin')->name('delete_reference');
    Route::post('bulk-delete', 'ReferenceController@bulkDelete')->middleware('role:admin')->name('bulk_delete_reference');
    Route::get('create', 'ReferenceController@create');
    Route::post('store', 'ReferenceController@store')->name('saveReference');
    Route::post('reference-details', 'ReferenceController@referenceDetails')->name('referenceDetails');
});

<?php

Route::group(['prefix' => 'clients', 'middleware' => ['auth', 'activated', 'activity', 'checkblocked']], function () {
    Route::get('create', 'ClientController@create')->name('create_client');
    Route::post('create', 'ClientController@store')->name('store_form');
    Route::get('category', 'ClientController@category')->name('client_category');
    Route::post('category', 'ClientController@categoryProcess')->middleware('permission:user.management')->name('store_category');
    Route::delete('category/{category_id}', 'ClientController@deleteCategory')->middleware('permission:user.management')->name('delete_client_category');
    Route::get('view', 'ClientController@view')->name('view_client');
    Route::get('', 'ClientController@view');
    Route::get('view-form-data/{id}', 'ClientController@getFormData')->name('get_client_data');
    Route::delete('delete/{id}', 'ClientController@delete')->middleware('permission:user.management')->name('delete_client');
    Route::get('edit/{form_id}', 'ClientController@edit')->name('edit_client');
    Route::post('update', 'ClientController@update')->name('update_client');

    Route::post('clientUploadDocuments', 'ClientController@uploadDocuments')->name('clientUploadDocuments');
    Route::post('clientEditUploadDocuments', 'ClientController@editUploadDocuments')->name('clientEditUploadDocuments');
    Route::post('clientDocumentDetails', 'ClientController@documentDetails')->name('clientDocumentDetails');
    Route::post('clientChangeStatus', 'ClientController@changeStatus')->middleware('permission:user.management')->name('clientChangeStatus');
});

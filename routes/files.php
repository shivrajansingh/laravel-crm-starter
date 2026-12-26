<?php

Route::group(['prefix' => 'files', 'middleware' => ['auth', 'activated', 'activity', 'checkblocked']], function () {
    Route::post('file_upload', 'FileController@fileUpload')->name('file_upload');
    Route::post('file_upload2', 'FileController@fileUpload2')->name('file_upload2');
    Route::get('file_upload2', 'FileController@home2');
    Route::get('download/{id}', 'FileController@download')->name('file_download');
    Route::post('user_bulk_upload', 'UsersManagementController@userBulkUpload')->middleware('role:admin')->name('user_bulk_upload');
    Route::post('client_bulk_upload', 'ClientController@clientBulkUpload')->middleware('permission:user.management')->name('client_bulk_upload');
});

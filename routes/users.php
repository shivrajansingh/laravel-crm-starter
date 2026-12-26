<?php

Route::group(['prefix' => 'users', 'middleware' => ['auth', 'activated', 'permission:user.management', 'activity', 'checkblocked']], function () {
    Route::get('category', 'UsersManagementController@category')->name('user_category');
    Route::post('category', 'UsersManagementController@categoryProcess')->name('store_user_category');
    Route::delete('category/{category_id}', 'UsersManagementController@deleteCategory')->name('delete_user_category');

    Route::post('uploadDocuments', 'UsersManagementController@uploadDocuments')->name('uploadDocuments');
    Route::post('editUploadDocuments', 'UsersManagementController@editUploadDocuments')->name('editUploadDocuments');
    Route::post('documentDetails', 'UsersManagementController@documentDetails')->name('documentDetails');
    Route::post('changeStatus', 'UsersManagementController@changeStatus')->middleware('role:admin')->name('changeStatus');

    // Route to upload employee avatar.
    Route::post('user-avatar/upload', ['as' => 'useravatar.upload', 'uses' => 'UsersManagementController@profilePicture']);
});

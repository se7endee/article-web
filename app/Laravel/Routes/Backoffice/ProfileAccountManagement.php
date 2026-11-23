<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'profile',
    'as' => 'profile_management.',
], function () {
    Route::get('/', ['as' => 'show', 'uses' => 'ProfileAccountManagementController@show']);
    Route::get('edit', ['as' => 'edit', 'uses' => 'ProfileAccountManagementController@edit']);
    Route::post('edit', ['uses' => 'ProfileAccountManagementController@update']);
});

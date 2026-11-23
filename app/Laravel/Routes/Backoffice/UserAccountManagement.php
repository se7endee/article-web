<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user-account-management',
    'as' => 'user_account_management.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserAccountManagementController@index']);

    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserAccountManagementController@edit']);
    Route::post('edit/{id}', ['uses' => 'UserAccountManagementController@update']);

    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserAccountManagementController@show']);

    Route::post('restrict/{id}', ['as' => 'restrict', 'uses' => 'UserAccountManagementController@restrict']);
    Route::post('unrestrict/{id}', ['as' => 'unrestrict', 'uses' => 'UserAccountManagementController@unrestrict']);
});

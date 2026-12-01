<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user-account-management',
    'as' => 'user_account_management.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserAccountManagementController@index']);

    Route::get('create', ['as' => 'create', 'uses' => 'UserAccountManagementController@create']);
    Route::post('create', ['uses' => 'UserAccountManagementController@store']);

    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserAccountManagementController@edit']);
    Route::post('edit/{id}', ['uses' => 'UserAccountManagementController@update']);

    Route::get('edit/{id}/password', ['as' => 'password', 'uses' => 'UserAccountManagementController@edit_password']);
    Route::post('edit/{id}/password', ['uses' => 'UserAccountManagementController@update_password']);

    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserAccountManagementController@show']);

    Route::post('show/{id}', ['uses' => 'UserAccountManagementController@restrict']);
});

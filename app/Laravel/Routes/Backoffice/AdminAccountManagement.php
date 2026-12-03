<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin-account-management',
    'as' => 'admin_account_management.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminAccountManagementController@index']);

    Route::get('create', ['as' => 'create', 'uses' => 'AdminAccountManagementController@create']);
    Route::post('create', ['uses' => 'AdminAccountManagementController@store']);

    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AdminAccountManagementController@edit']);
    Route::post('edit/{id}', ['uses' => 'AdminAccountManagementController@update']);

    Route::get('edit/{id}/password', ['as' => 'password', 'uses' => 'AdminAccountManagementController@edit_password']);
    Route::post('edit/{id}/password', ['uses' => 'AdminAccountManagementController@update_password']);

    Route::get('show/{id}', ['as' => 'show', 'uses' => 'AdminAccountManagementController@show']);
});

<?php

Route::group(['namespace' => "Admin",    'prefix' => 'admin/auth',  'as' => 'admin.auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'AuthenticationController@refresh_token'])
        ->middleware(['api.auth:admin_api,admin,true']);

    Route::group(['middleware' => ['api.auth:admin_api,admin']], function () {
        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
        Route::post('check-login', ['as' => 'check_login', 'uses' => 'AuthenticationController@check_login']);
    });
});

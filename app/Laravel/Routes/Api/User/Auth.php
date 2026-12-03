<?php

Route::group(['namespace' => "User",  'prefix' => 'user/auth',  'as' => 'user.auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'AuthenticationController@refresh_token'])
        ->middleware(['api.auth:api,user,true']);

    Route::group(['middleware' => ['api.auth:api,user']], function () {
        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
        Route::post('check-login', ['as' => 'check_login', 'uses' => 'AuthenticationController@check_login']);
    });
});

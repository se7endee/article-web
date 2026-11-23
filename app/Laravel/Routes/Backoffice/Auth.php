<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'auth.',
    'middleware' => ["backoffice.guest"]
], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AuthenticationController@authenticate']);

    Route::get('register', ['as' => 'register', 'uses' => 'AuthenticationController@register']);
    Route::post('register', ['as' => 'store', 'uses' => 'AuthenticationController@store']);
});

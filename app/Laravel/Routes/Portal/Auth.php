<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'auth.',
    'middleware' => ["portal.guest"]
], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AuthenticationController@authenticate']);
});

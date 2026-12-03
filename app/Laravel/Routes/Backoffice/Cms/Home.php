<?php

Route::group([
    'prefix' => 'home',
    'as' => 'home.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'HomeController@index']);
    Route::post('/', ['uses' => 'HomeController@update']);
    Route::post('reset', ['as' => 'reset', 'uses' => 'HomeController@reset']);

    Route::post('up/{id}', ['as' => 'up', 'uses' => 'HomeController@up']);
    Route::post('down/{id}', ['as' => 'down', 'uses' => 'HomeController@down']);

    Route::post('hide/{id}', ['as' => 'hide', 'uses' => 'HomeController@hide']);
});

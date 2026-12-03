<?php

Route::group([
    'prefix' => 'about',
    'as' => 'about.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AboutController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AboutController@create']);
    Route::post('create', ['uses' => 'AboutController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AboutController@edit']);
    Route::post('edit/{id}', ['uses' => 'AboutController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'AboutController@destroy']);

    Route::post('reset', ['as' => 'reset', 'uses' => 'AboutController@reset']);

    Route::post('up/{id}', ['as' => 'up', 'uses' => 'AboutController@up']);
    Route::post('down/{id}', ['as' => 'down', 'uses' => 'AboutController@down']);

    Route::post('hide/{id}', ['as' => 'hide', 'uses' => 'AboutController@hide']);
});

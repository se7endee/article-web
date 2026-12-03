<?php

Route::group([
    'prefix' => 'contact',
    'as' => 'contact.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'ContactController@create']);
    Route::post('create', ['uses' => 'ContactController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'ContactController@edit']);
    Route::post('edit/{id}', ['uses' => 'ContactController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'ContactController@destroy']);

    Route::post('reset', ['as' => 'reset', 'uses' => 'ContactController@reset']);

    Route::post('up/{id}', ['as' => 'up', 'uses' => 'ContactController@up']);
    Route::post('down/{id}', ['as' => 'down', 'uses' => 'ContactController@down']);

    Route::post('hide/{id}', ['as' => 'hide', 'uses' => 'ContactController@hide']);
});

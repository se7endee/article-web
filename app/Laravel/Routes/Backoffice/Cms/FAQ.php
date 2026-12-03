<?php

Route::group([
    'prefix' => 'faq',
    'as' => 'faq.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'FaqController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'FaqController@create']);
    Route::post('create', ['uses' => 'FaqController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'FaqController@edit']);
    Route::post('edit/{id}', ['uses' => 'FaqController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'FaqController@destroy']);

    Route::post('reset', ['as' => 'reset', 'uses' => 'FaqController@reset']);

    Route::post('up/{id}', ['as' => 'up', 'uses' => 'FaqController@up']);
    Route::post('down/{id}', ['as' => 'down', 'uses' => 'FaqController@down']);

    Route::post('hide/{id}', ['as' => 'hide', 'uses' => 'FaqController@hide']);
});

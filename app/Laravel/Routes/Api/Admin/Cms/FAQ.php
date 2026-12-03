<?php

Route::group(['prefix' => 'faq', 'as' => 'faq.',], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'FaqController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'FaqController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'FaqController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'FaqController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'FaqController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'FaqController@restore']);
});

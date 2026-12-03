<?php

Route::group(['as' => 'users.',   'prefix' => 'users'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'UserController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'UserController@store']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'UserController@deleted']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'UserController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'UserController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'UserController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'UserController@restore']);
});

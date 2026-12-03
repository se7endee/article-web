<?php

Route::group(['as' => 'admins.', 'prefix' => 'admins'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'AdminController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'AdminController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'AdminController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AdminController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'AdminController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AdminController@restore']);
});

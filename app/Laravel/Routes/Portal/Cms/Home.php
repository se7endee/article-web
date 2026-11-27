<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('home/create', ['as' => 'home.create', 'uses' => 'HomeController@create']);
    Route::post('home/create', ['uses' => 'HomeController@store']);
    Route::get('home/{id}', ['as' => 'home.edit', 'uses' => 'HomeController@edit']);
    Route::post('home/{id}', ['uses' => 'HomeController@update']);
    Route::delete('home/{id}', ['uses' => 'HomeController@destroy']);
});

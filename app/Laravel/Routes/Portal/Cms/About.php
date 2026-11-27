<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('about', ['as' => 'about', 'uses' => 'AboutController@index']);
    Route::get('about/create', ['as' => 'about.create', 'uses' => 'AboutController@create']);
    Route::post('about/create', ['uses' => 'AboutController@store']);
    Route::get('about/{id}', ['as' => 'about.edit', 'uses' => 'AboutController@edit']);
    Route::post('about/{id}', ['uses' => 'AboutController@update']);
    Route::delete('about/{id}', ['uses' => 'AboutController@destroy']);
});

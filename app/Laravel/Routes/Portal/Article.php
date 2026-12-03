<?php

use Illuminate\Support\Facades\Route;


Route::group([
    'prefix' => 'article',
    'as' => 'article.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'ArticleController@create']);
    Route::post('create', ['uses' => 'ArticleController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'ArticleController@edit']);
    Route::post('edit/{id}', ['uses' => 'ArticleController@update']);
    Route::delete('edit/{id}', ['uses' => 'ArticleController@destroy']);
});

<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('article', ['as' => 'article', 'uses' => 'ArticleController@index']);
    Route::get('article/create', ['as' => 'article.create', 'uses' => 'ArticleController@create']);
    Route::post('article/create', ['uses' => 'ArticleController@store']);
    Route::get('article/{id}', ['as' => 'article.edit', 'uses' => 'ArticleController@edit']);
    Route::post('article/{id}', ['uses' => 'ArticleController@update']);
    Route::delete('article/{id}', ['uses' => 'ArticleController@destroy']);
});

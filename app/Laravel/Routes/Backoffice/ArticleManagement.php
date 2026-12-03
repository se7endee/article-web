<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'article-management',
    'as' => 'article_management.',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleManagementController@index']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'ArticleManagementController@show']);
    Route::post('show/{id}', ['uses' => 'ArticleManagementController@feature']);
});
